<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\PartnerEarning;
use App\Models\UserNotification;
use App\Models\Withdrawal;
use App\Services\IrisService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class WithdrawalController extends Controller
{
    public function __construct(private IrisService $iris) {}

    // GET /admin/withdrawals
    public function index(Request $request): View
    {
        $query = Withdrawal::with('tukang:id,name,phone,email');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas(
                'tukang',
                fn($q) =>
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
            );
        }

        $withdrawals   = $query->latest()->paginate($request->get('per_page', 15))->withQueryString();
        $pendingCount  = Withdrawal::where('status', 'pending')->count();
        $pendingAmount = Withdrawal::where('status', 'pending')->sum('amount');

        // Iris belum aktif untuk akun ini — saldo Iris tidak ditampilkan sampai
        // fitur disbursement diaktifkan oleh Midtrans. Withdrawal diproses manual sementara.
        $irisBalance = null;

        return view('admin.withdrawals.index', [
            'withdrawals'   => $withdrawals,
            'pendingCount'  => $pendingCount,
            'pendingAmount' => $pendingAmount,
            'irisBalance'   => $irisBalance,
            'status'        => $request->status,
        ]);
    }

    // GET /admin/withdrawals/{withdrawal}
    public function show(Withdrawal $withdrawal): View
    {
        $withdrawal->load('tukang:id,name,phone,email');

        // Iris belum aktif — detail payout dari Iris tidak diambil.
        $irisData = null;

        return view('admin.withdrawals.show', [
            'withdrawal' => $withdrawal,
            'irisData'   => $irisData,
        ]);
    }

    // // POST /admin/withdrawals/{withdrawal}/approve
    // // Approve manual: admin transfer sendiri lewat bank, lalu catat nomor referensi transfer di sini.
    // // Tidak memanggil Iris sama sekali — dipakai sementara sampai Iris diaktifkan Midtrans.
    // public function approve(Request $request, Withdrawal $withdrawal): RedirectResponse
    // {
    //     if (!in_array($withdrawal->status, ['pending', 'processing'])) {
    //         return back()->with('error', 'Withdrawal tidak bisa diapprove dengan status: ' . $withdrawal->status);
    //     }

    //     $request->validate([
    //         'reference_id' => 'nullable|string|max:100',
    //         'notes'        => 'nullable|string|max:255',
    //     ]);

    //     DB::beginTransaction();
    //     try {
    //         // 1. Update withdrawal → success
    //         $withdrawal->update([
    //             'status'       => 'success',
    //             'reference_id' => $request->reference_id,
    //             'notes'        => $request->notes,
    //             'processed_at' => now(),
    //         ]);

    //         // 2. Update PartnerEarning settled → paid (FIFO sampai amount withdrawal terpenuhi)
    //         $tukangId        = $withdrawal->tukang_id;
    //         $remainingAmount = (float) $withdrawal->amount;

    //         $settledEarnings = PartnerEarning::where('tukang_id', $tukangId)
    //             ->where('status', 'settled')
    //             ->orderBy('settled_at')
    //             ->get();

    //         foreach ($settledEarnings as $earning) {
    //             if ($remainingAmount <= 0) {
    //                 break;
    //             }
    //             $earning->update(['status' => 'paid']);
    //             $remainingAmount -= (float) $earning->amount;
    //         }

    //         // 3. Notifikasi ke tukang
    //         UserNotification::send(
    //             userId: $tukangId,
    //             title: 'Penarikan Saldo Disetujui',
    //             body: 'Permintaan penarikan saldo kamu telah diproses dan berhasil dikirim.',
    //             type: 'withdrawal_approved',
    //             notifiable: $withdrawal,
    //             data: [
    //                 'withdrawal_id' => $withdrawal->id,
    //                 'amount'        => $withdrawal->amount,
    //                 'reference_id'  => $withdrawal->reference_id,
    //             ],
    //         );

    //         DB::commit();

    //         return redirect()->route('admin.withdrawals.index')
    //             ->with('success', 'Withdrawal berhasil diapprove dan ditandai selesai.');
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         Log::error('Admin approve withdrawal (manual) failed', [
    //             'withdrawal_id' => $withdrawal->id,
    //             'message'       => $e->getMessage(),
    //         ]);
    //         return back()->with('error', 'Gagal approve withdrawal: ' . $e->getMessage());
    //     }
    // }



    ///////approve baru////////////////
        // POST /admin/withdrawals/{withdrawal}/approve
    // Approve manual: admin transfer sendiri lewat bank, lalu catat nomor referensi transfer di sini.
    // Tidak memanggil Iris sama sekali — dipakai sementara sampai Iris diaktifkan Midtrans.
    public function approve(Request $request, Withdrawal $withdrawal): RedirectResponse
    {
        if (!in_array($withdrawal->status, ['pending', 'processing'])) {
            return back()->with('error', 'Withdrawal tidak bisa diapprove dengan status: ' . $withdrawal->status);
        }

        $request->validate([
            'reference_id' => 'nullable|string|max:100',
            'notes'        => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            // 1. Update withdrawal → success
            $withdrawal->update([
                'status'       => 'success',
                'reference_id' => $request->reference_id,
                'notes'        => $request->notes,
                'processed_at' => now(),
            ]);

            // 2. Kurangi PartnerEarning settled secara PARTIAL (FIFO) sampai amount withdrawal terpenuhi
            $tukangId        = $withdrawal->tukang_id;
            $remainingAmount = (float) $withdrawal->amount;

            $settledEarnings = PartnerEarning::where('tukang_id', $tukangId)
                ->where('status', 'settled')
                ->orderBy('settled_at')
                ->get();

            $availableTotal = $settledEarnings->sum(fn($e) => $e->remaining_amount);

            if ($availableTotal < $remainingAmount) {
                DB::rollBack();
                return back()->with('error', 'Saldo settled tukang tidak mencukupi untuk withdrawal ini. Tersedia: Rp ' . number_format($availableTotal, 0, ',', '.'));
            }

            foreach ($settledEarnings as $earning) {
                if ($remainingAmount <= 0) {
                    break;
                }

                $available = $earning->remaining_amount;

                if ($available <= 0) {
                    continue;
                }

                $take = min($available, $remainingAmount);
                $newPaidAmount = (float) $earning->paid_amount + $take;

                $earning->update([
                    'paid_amount' => $newPaidAmount,
                    // hanya tandai 'paid' kalau benar-benar sudah habis, kalau belum tetap 'settled'
                    'status' => $newPaidAmount >= (float) $earning->amount ? 'paid' : 'settled',
                ]);

                $remainingAmount -= $take;
            }

            // 3. Notifikasi ke tukang
            UserNotification::send(
                userId: $tukangId,
                title: 'Penarikan Saldo Disetujui',
                body: 'Permintaan penarikan saldo kamu telah diproses dan berhasil dikirim.',
                type: 'withdrawal_approved',
                notifiable: $withdrawal,
                data: [
                    'withdrawal_id' => $withdrawal->id,
                    'amount'        => $withdrawal->amount,
                    'reference_id'  => $withdrawal->reference_id,
                ],
            );

            DB::commit();

            return redirect()->route('admin.withdrawals.index')
                ->with('success', 'Withdrawal berhasil diapprove dan ditandai selesai.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Admin approve withdrawal (manual) failed', [
                'withdrawal_id' => $withdrawal->id,
                'message'       => $e->getMessage(),
            ]);
            return back()->with('error', 'Gagal approve withdrawal: ' . $e->getMessage());
        }
    }


    
    // POST /admin/withdrawals/{withdrawal}/reject
    // Tolak withdrawal (refund saldo ke tukang)
    public function reject(Request $request, Withdrawal $withdrawal): RedirectResponse
    {
        if (!in_array($withdrawal->status, ['pending', 'processing'])) {
            return back()->with('error', 'Withdrawal ini tidak dapat ditolak.');
        }

        $request->validate([
            'notes' => 'required|string|max:255',
        ]);

        $withdrawal->update([
            'status'       => 'failed',
            'notes'        => $request->notes,
            'processed_at' => now(),
        ]);

        UserNotification::send(
            userId: $withdrawal->tukang_id,
            title: 'Penarikan Saldo Ditolak',
            body: 'Permintaan penarikan saldo kamu ditolak. Alasan: ' . $request->notes,
            type: 'withdrawal_rejected',
            notifiable: $withdrawal,
            data: ['withdrawal_id' => $withdrawal->id],
        );

        return back()->with('success', 'Withdrawal berhasil ditolak.');
    }

    // POST /admin/withdrawals/{withdrawal}/sync
    // Iris belum aktif — sync status otomatis tidak tersedia untuk saat ini.
    public function syncStatus(Withdrawal $withdrawal): RedirectResponse
    {
        return back()->with('error', 'Sync otomatis via Iris belum tersedia — proses withdrawal ini secara manual lewat tombol Approve.');
    }
}
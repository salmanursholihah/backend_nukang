<?php
namespace App\Http\Controllers\Web\Tukang;

use App\Http\Controllers\Controller;
use App\Models\PartnerEarning;
use App\Models\Withdrawal;
use App\Services\IrisService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class WithdrawalController extends Controller
{
    public function __construct(private IrisService $iris) {}

    // GET /tukang/withdrawals
    public function index(Request $request): View
    {
        $query = Withdrawal::where('tukang_id', $request->user()->id);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $withdrawals = $query->latest()->paginate($request->get('per_page', 10))->withQueryString();

        return view('tukang.withdrawals.index', [
            'withdrawals'      => $withdrawals,
            'availableBalance' => $this->calculateAvailableBalance($request->user()->id),
        ]);
    }

    // GET /tukang/withdrawals/create
    public function create(Request $request): View
    {
        return view('tukang.withdrawals.create', [
            'availableBalance' => $this->calculateAvailableBalance($request->user()->id),
        ]);
    }

    // POST /tukang/withdrawals
    // Iris belum aktif — withdrawal dibuat berstatus 'pending' dan menunggu
    // diproses manual oleh admin (transfer manual + approve di sisi admin).
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'amount'              => 'required|numeric|min:50000',
            'bank_name'           => 'required|string|max:50',
            'bank_account_number' => 'required|string|max:30',
            'bank_account_name'   => 'required|string|max:100',
            'notes'               => 'nullable|string|max:255',
        ]);

        $tukangId = $request->user()->id;

        $availableBalance = $this->calculateAvailableBalance($tukangId);

        if ($request->amount > $availableBalance) {
            return back()->withInput()->with('error', 'Saldo tidak cukup. Saldo tersedia: Rp '
                . number_format($availableBalance, 0, ',', '.'));
        }

        $hasPending = Withdrawal::where('tukang_id', $tukangId)
            ->whereIn('status', ['pending', 'processing'])
            ->exists();

        if ($hasPending) {
            return back()->with('error', 'Masih ada penarikan yang sedang diproses. '
                . 'Tunggu hingga selesai sebelum mengajukan yang baru.');
        }

        $referenceNo = 'WD-' . $tukangId . '-' . Str::upper(Str::random(8));

        DB::beginTransaction();
        try {
            $withdrawal = Withdrawal::create([
                'tukang_id'           => $tukangId,
                'amount'              => $request->amount,
                'bank_name'           => strtoupper($request->bank_name),
                'bank_account_number' => $request->bank_account_number,
                'bank_account_name'   => $request->bank_account_name,
                'notes'               => $request->input('notes'),
                'status'              => 'pending',
                'reference_id'        => $referenceNo,
                'processed_at'        => null,
            ]);

            DB::commit();

            return redirect()->route('tukang.withdrawals.show', $withdrawal->id)
                ->with('success', 'Permintaan penarikan berhasil diajukan. '
                    . 'Admin akan memproses transfer secara manual dalam waktu dekat.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('WithdrawalController::store DB error', ['message' => $e->getMessage()]);
            return back()->with('error', 'Gagal menyimpan data penarikan. Silakan coba lagi.');
        }
    }

    // GET /tukang/withdrawals/{withdrawal}
    public function show(Request $request, Withdrawal $withdrawal): View
    {
        abort_unless($withdrawal->tukang_id === $request->user()->id, 404, 'Data penarikan tidak ditemukan.');

        return view('tukang.withdrawals.show', [
            'withdrawal' => $withdrawal->fresh(),
        ]);
    }

    // POST /iris/webhook — dipertahankan agar tidak 404 jika ada callback lama yang
    // masih terkonfigurasi di Midtrans, tapi tidak dipakai secara aktif selagi Iris nonaktif.
    public function irisWebhook(Request $request)
    {
        Log::info('Iris webhook received (Iris currently inactive for this account)', $request->all());

        $referenceNo = $request->input('reference_no');
        $irisStatus  = $request->input('status');

        if (!$referenceNo || !$irisStatus) {
            return response()->json(['message' => 'Invalid payload'], 400);
        }

        $withdrawal = Withdrawal::where('iris_reference_no', $referenceNo)->first();

        if (!$withdrawal) {
            Log::warning('Iris webhook: withdrawal not found', ['reference_no' => $referenceNo]);
            return response()->json(['message' => 'Withdrawal not found'], 404);
        }

        DB::beginTransaction();
        try {
            $newStatus = match ($irisStatus) {
                'processed' => 'success',
                'failed'    => 'failed',
                default     => 'processing',
            };

            $withdrawal->update([
                'iris_status'  => $irisStatus,
                'status'       => $newStatus,
                'processed_at' => in_array($irisStatus, ['processed', 'failed']) ? now() : $withdrawal->processed_at,
            ]);

            if ($newStatus === 'success') {
                // NOTE: baris ini sebaiknya juga diganti pola partial-payoff seperti di
                // Admin\WithdrawalController::approve() (pakai paid_amount + remaining_amount),
                // bukan langsung set semua earning 'settled' jadi 'paid'. Kalau webhook Iris
                // ini memang tidak dipakai aktif saat ini, boleh dibiarkan tapi jangan lupa
                // disinkronkan nanti saat Iris diaktifkan.
                PartnerEarning::where('tukang_id', $withdrawal->tukang_id)
                    ->where('status', 'settled')
                    ->update(['status' => 'paid']);
            }

            DB::commit();
            return response()->json(['message' => 'Webhook processed successfully']);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Iris webhook processing error', [
                'message'      => $e->getMessage(),
                'reference_no' => $referenceNo,
            ]);
            return response()->json(['message' => 'Internal server error'], 500);
        }
    }

    /**
     * Hitung saldo tersedia mitra secara konsisten dengan Admin\WithdrawalController::approve().
     *
     * Dasar hitung: sisa (remaining_amount = amount - paid_amount) dari semua earning yang
     * sudah settled ATAU paid, dikurangi withdrawal yang masih pending/processing (BELUM
     * berstatus success). Withdrawal yang sudah 'success' TIDAK dikurangi lagi di sini karena
     * konsumsinya sudah tercermin lewat paid_amount pada earning (lihat Admin::approve()).
     *
     * Ini menghindari double-subtract yang terjadi kalau saldo dihitung dari
     * sum(amount status=settled) - sum(withdrawal status success/pending/processing),
     * yang bisa jadi negatif begitu sebuah earning lunas total (status berubah jadi 'paid'
     * dan hilang dari hitungan 'settled', padahal withdrawal-nya masih ikut dikurangi).
     */
    private function calculateAvailableBalance(int $tukangId): float
    {
        $totalRemaining = PartnerEarning::where('tukang_id', $tukangId)
            ->whereIn('status', ['settled', 'paid'])
            ->get()
            ->sum(fn ($earning) => $earning->remaining_amount);

        $totalPendingWithdrawal = Withdrawal::where('tukang_id', $tukangId)
            ->whereIn('status', ['pending', 'processing'])
            ->sum('amount');

        return (float) $totalRemaining - (float) $totalPendingWithdrawal;
    }
}


// namespace App\Http\Controllers\Web\Tukang;

// use App\Http\Controllers\Controller;
// use App\Models\PartnerEarning;
// use App\Models\Withdrawal;
// use App\Services\IrisService;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\DB;
// use Illuminate\Support\Facades\Log;
// use Illuminate\Support\Str;
// use Illuminate\View\View;
// use Illuminate\Http\RedirectResponse;

// class WithdrawalController extends Controller
// {
//     public function __construct(private IrisService $iris) {}

//     // GET /tukang/withdrawals
//     public function index(Request $request): View
//     {
//         $query = Withdrawal::where('tukang_id', $request->user()->id);

//         if ($request->filled('status')) {
//             $query->where('status', $request->status);
//         }

//         $withdrawals = $query->latest()->paginate($request->get('per_page', 10))->withQueryString();

//         return view('tukang.withdrawals.index', [
//             'withdrawals' => $withdrawals,
//         ]);
//     }

//     // GET /tukang/withdrawals/create
//     public function create(): View
//     {
//         return view('tukang.withdrawals.create');
//     }

//     // POST /tukang/withdrawals
//     // Iris belum aktif — withdrawal dibuat berstatus 'pending' dan menunggu
//     // diproses manual oleh admin (transfer manual + approve di sisi admin).
//     public function store(Request $request): RedirectResponse
//     {
//         $request->validate([
//             'amount'              => 'required|numeric|min:50000',
//             'bank_name'           => 'required|string|max:50',
//             'bank_account_number' => 'required|string|max:30',
//             'bank_account_name'   => 'required|string|max:100',
//             'notes'               => 'nullable|string|max:255',
//         ]);

//         $tukangId = $request->user()->id;

//         $totalSettled = PartnerEarning::where('tukang_id', $tukangId)
//             ->where('status', 'settled')
//             ->sum('amount');

//         $totalWithdrawn = Withdrawal::where('tukang_id', $tukangId)
//             ->whereIn('status', ['pending', 'processing', 'success'])
//             ->sum('amount');

//         $availableBalance = $totalSettled - $totalWithdrawn;

//         if ($request->amount > $availableBalance) {
//             return back()->withInput()->with('error', 'Saldo tidak cukup. Saldo tersedia: Rp '
//                 . number_format($availableBalance, 0, ',', '.'));
//         }

//         $hasPending = Withdrawal::where('tukang_id', $tukangId)
//             ->whereIn('status', ['pending', 'processing'])
//             ->exists();

//         if ($hasPending) {
//             return back()->with('error', 'Masih ada penarikan yang sedang diproses. '
//                 . 'Tunggu hingga selesai sebelum mengajukan yang baru.');
//         }

//         $referenceNo = 'WD-' . $tukangId . '-' . Str::upper(Str::random(8));

//         DB::beginTransaction();
//         try {
//             $withdrawal = Withdrawal::create([
//                 'tukang_id'           => $tukangId,
//                 'amount'              => $request->amount,
//                 'bank_name'           => strtoupper($request->bank_name),
//                 'bank_account_number' => $request->bank_account_number,
//                 'bank_account_name'   => $request->bank_account_name,
//                 'notes'               => $request->input('notes'),
//                 'status'              => 'pending',
//                 'reference_id'        => $referenceNo,
//                 'processed_at'        => null,
//             ]);

//             DB::commit();

//             return redirect()->route('tukang.withdrawals.show', $withdrawal->id)
//                 ->with('success', 'Permintaan penarikan berhasil diajukan. '
//                     . 'Admin akan memproses transfer secara manual dalam waktu dekat.');
//         } catch (\Exception $e) {
//             DB::rollBack();
//             Log::error('WithdrawalController::store DB error', ['message' => $e->getMessage()]);
//             return back()->with('error', 'Gagal menyimpan data penarikan. Silakan coba lagi.');
//         }
//     }

//     // GET /tukang/withdrawals/{withdrawal}
//     public function show(Request $request, Withdrawal $withdrawal): View
//     {
//         abort_unless($withdrawal->tukang_id === $request->user()->id, 404, 'Data penarikan tidak ditemukan.');

//         return view('tukang.withdrawals.show', [
//             'withdrawal' => $withdrawal->fresh(),
//         ]);
//     }

//     // POST /iris/webhook — dipertahankan agar tidak 404 jika ada callback lama yang
//     // masih terkonfigurasi di Midtrans, tapi tidak dipakai secara aktif selagi Iris nonaktif.
//     public function irisWebhook(Request $request)
//     {
//         Log::info('Iris webhook received (Iris currently inactive for this account)', $request->all());

//         $referenceNo = $request->input('reference_no');
//         $irisStatus  = $request->input('status');

//         if (!$referenceNo || !$irisStatus) {
//             return response()->json(['message' => 'Invalid payload'], 400);
//         }

//         $withdrawal = Withdrawal::where('iris_reference_no', $referenceNo)->first();

//         if (!$withdrawal) {
//             Log::warning('Iris webhook: withdrawal not found', ['reference_no' => $referenceNo]);
//             return response()->json(['message' => 'Withdrawal not found'], 404);
//         }

//         DB::beginTransaction();
//         try {
//             $newStatus = match ($irisStatus) {
//                 'processed' => 'success',
//                 'failed'    => 'failed',
//                 default     => 'processing',
//             };

//             $withdrawal->update([
//                 'iris_status'  => $irisStatus,
//                 'status'       => $newStatus,
//                 'processed_at' => in_array($irisStatus, ['processed', 'failed']) ? now() : $withdrawal->processed_at,
//             ]);

//             if ($newStatus === 'success') {
//                 PartnerEarning::where('tukang_id', $withdrawal->tukang_id)
//                     ->where('status', 'settled')
//                     ->update(['status' => 'paid']);
//             }

//             DB::commit();
//             return response()->json(['message' => 'Webhook processed successfully']);
//         } catch (\Exception $e) {
//             DB::rollBack();
//             Log::error('Iris webhook processing error', [
//                 'message'      => $e->getMessage(),
//                 'reference_no' => $referenceNo,
//             ]);
//             return response()->json(['message' => 'Internal server error'], 500);
//         }
//     }
// }




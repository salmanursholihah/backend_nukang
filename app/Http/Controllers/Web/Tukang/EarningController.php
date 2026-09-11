<?php

namespace App\Http\Controllers\Web\Tukang;

use App\Http\Controllers\Controller;
use App\Models\PartnerEarning;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EarningController extends Controller
{
    // GET /tukang/earnings
    public function index(Request $request): View
    {
        $query = PartnerEarning::with('order:id,order_number,service_date,completed_at')
            ->where('tukang_id', $request->user()->id);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $earnings = $query->latest()->paginate($request->get('per_page', 10))->withQueryString();

        return view('tukang.earnings.index', [
            'earnings' => $earnings,
            'summary'  => $this->buildSummary($request->user()->id),
        ]);
    }

    // GET /tukang/earnings/summary
    public function summary(Request $request): View
    {
        return view('tukang.earnings.summary', [
            'summary' => $this->buildSummary($request->user()->id),
        ]);
    }

    private function buildSummary(int $tukangId): array
    {
        $totals = PartnerEarning::where('tukang_id', $tukangId)
            ->selectRaw('
                SUM(amount) as total_earned,
                SUM(CASE WHEN status = "pending"  THEN amount ELSE 0 END) as total_pending,
                SUM(CASE WHEN status = "settled"  THEN amount ELSE 0 END) as total_settled,
                SUM(CASE WHEN status = "paid"     THEN amount ELSE 0 END) as total_paid,
                SUM(platform_fee) as total_platform_fee,
                COUNT(*) as total_jobs
            ')
            ->first();

        // FIX: samakan dengan Tukang\WithdrawalController::calculateAvailableBalance().
        // Rumus lama pakai total_settled - withdrawn(pending+processing+success), yang bisa
        // jadi negatif begitu sebuah earning lunas total (statusnya pindah ke 'paid' dan hilang
        // dari total_settled, padahal withdrawal 'success'-nya masih ikut dikurangi di sini).
        $totalRemaining = PartnerEarning::where('tukang_id', $tukangId)
            ->whereIn('status', ['settled', 'paid'])
            ->get()
            ->sum(fn ($earning) => $earning->remaining_amount);

        $pendingWithdrawal = Withdrawal::where('tukang_id', $tukangId)
            ->whereIn('status', ['pending', 'processing'])
            ->sum('amount');

        $availableBalance = $totalRemaining - $pendingWithdrawal;

        return [
            'available_balance'  => max(0, $availableBalance),
            'total_earned'       => $totals->total_earned      ?? 0,
            'total_pending'      => $totals->total_pending     ?? 0,
            'total_settled'      => $totals->total_settled     ?? 0,
            'total_paid'         => $totals->total_paid        ?? 0,
            'total_platform_fee' => $totals->total_platform_fee ?? 0,
            'total_jobs'         => $totals->total_jobs        ?? 0,
        ];
    }
}
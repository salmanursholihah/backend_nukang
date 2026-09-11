<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\SurveyRequest;
use App\Models\User;
use App\Models\Withdrawal;
use Illuminate\View\View;

class DashboardController extends Controller
{
    // GET /admin/dashboard
    public function index(): View
    {
        // ── User Stats ────────────────────────────────────────
        $totalCustomers = User::where('role', 'customer')->count();
        $totalTukangs   = User::where('role', 'tukang')->count();
        $newUsersToday  = User::whereDate('created_at', today())->count();
        $unverifiedTukangs = User::where('role', 'tukang')
            ->whereHas('tukangProfile', fn($q) => $q->where('is_verified', false))
            ->count();

        // ── Order Stats ───────────────────────────────────────
        $orderStats = Order::selectRaw('
            count(*) as total,
            SUM(CASE WHEN status = "pending"     THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN status = "accepted"    THEN 1 ELSE 0 END) as accepted,
            SUM(CASE WHEN status = "on_progress" THEN 1 ELSE 0 END) as on_progress,
            SUM(CASE WHEN status = "completed"   THEN 1 ELSE 0 END) as completed,
            SUM(CASE WHEN status = "cancelled"   THEN 1 ELSE 0 END) as cancelled
        ')->first();

        // ── Revenue Stats ─────────────────────────────────────
        $revenueStats = Order::where('status', 'completed')
            ->selectRaw('
                SUM(total_price) as total_revenue,
                SUM(service_fee) as total_platform_fee,
                COUNT(*) as total_completed
            ')->first();

        $revenueToday = Order::where('status', 'completed')
            ->whereDate('completed_at', today())
            ->sum('service_fee');

        $revenueThisMonth = Order::where('status', 'completed')
            ->whereMonth('completed_at', now()->month)
            ->whereYear('completed_at', now()->year)
            ->sum('service_fee');

        // ── Pending Actions ───────────────────────────────────
        $pendingWithdrawals = Withdrawal::where('status', 'pending')->count();
        $pendingAmount      = Withdrawal::where('status', 'pending')->sum('amount');
        $pendingSurveys     = SurveyRequest::where('status', 'requested')->count();

        // ── Chart Data — Order per hari (7 hari terakhir) ─────
        $chartOrders = Order::selectRaw('DATE(created_at) as date, COUNT(*) as total')
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total', 'date')
            ->toArray();

        // ── Chart Data — Revenue per hari (7 hari terakhir) ───
        $chartRevenue = Order::where('status', 'completed')
            ->selectRaw('DATE(completed_at) as date, SUM(service_fee) as total')
            ->where('completed_at', '>=', now()->subDays(6)->startOfDay())
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total', 'date')
            ->toArray();

        // ── Recent Orders (5 terbaru) ─────────────────────────
        $recentOrders = Order::with(['customer:id,name', 'tukang:id,name'])
            ->latest()
            ->limit(5)
            ->get();

        // ── Recent Withdrawals (5 terbaru pending) ────────────
        $recentWithdrawals = Withdrawal::with('tukang:id,name')
            ->where('status', 'pending')
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard.index', [
            'users' => [
                'total_customers'    => $totalCustomers,
                'total_tukangs'      => $totalTukangs,
                'new_today'          => $newUsersToday,
                'unverified_tukangs' => $unverifiedTukangs,
            ],
            'orders' => $orderStats,
            'revenue' => [
                'total_revenue'      => $revenueStats->total_revenue ?? 0,
                'total_platform_fee' => $revenueStats->total_platform_fee ?? 0,
                'today'              => $revenueToday,
                'this_month'         => $revenueThisMonth,
            ],
            'withdrawals' => [
                'pending_count'  => $pendingWithdrawals,
                'pending_amount' => $pendingAmount,
            ],
            'surveys' => [
                'pending_count' => $pendingSurveys,
            ],
            'chartOrders'        => $chartOrders,
            'chartRevenue'       => $chartRevenue,
            'recentOrders'       => $recentOrders,
            'recentWithdrawals'  => $recentWithdrawals,
        ]);
    }
}

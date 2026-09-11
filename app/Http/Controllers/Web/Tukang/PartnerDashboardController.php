<?php

namespace App\Http\Controllers\Web\Tukang;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\SurveyRequest;
use App\Models\PartnerEarning;
use App\Models\Withdrawal;
use Illuminate\View\View;

class PartnerDashboardController extends Controller
{
    // GET /tukang/dashboard
    public function index(Request $request): View
    {
        $partner   = $request->user();
        $partnerId = $partner->id;

        $orderStats = Order::where('tukang_id', $partnerId)
            ->selectRaw("
                COUNT(*) as total,
                SUM(CASE WHEN status = 'pending'    THEN 1 ELSE 0 END) as pending,
                SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) as in_progress,
                SUM(CASE WHEN status = 'completed'  THEN 1 ELSE 0 END) as completed,
                SUM(CASE WHEN status = 'cancelled'  THEN 1 ELSE 0 END) as cancelled
            ")
            ->first();

        $surveyStats = SurveyRequest::where('tukang_id', $partnerId)
            ->selectRaw("
                COUNT(*) as total,
                SUM(CASE WHEN status = 'pending'   THEN 1 ELSE 0 END) as pending,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed
            ")
            ->first();

        $earningStats = PartnerEarning::where('tukang_id', $partnerId)
            ->selectRaw("
                COALESCE(SUM(amount), 0)                                              as total_earned,
                COALESCE(SUM(CASE WHEN status = 'pending' THEN amount ELSE 0 END), 0) as pending_balance,
                COALESCE(SUM(CASE WHEN status = 'settled' THEN amount ELSE 0 END), 0) as settled_balance
            ")
            ->first();

        $totalWithdrawn = Withdrawal::where('tukang_id', $partnerId)
            ->where('status', 'approved')
            ->sum('amount');

        $availableBalance = max(0, $earningStats->settled_balance - $totalWithdrawn);

        $recentOrders = Order::where('tukang_id', $partnerId)
            ->with(['customer:id,name,avatar', 'details:id,order_id,service_name'])
            ->latest()
            ->limit(5)
            ->get();

        $pendingSurveys = SurveyRequest::where('tukang_id', $partnerId)
            ->whereIn('status', ['assigned', 'accepted'])
            ->with(['customer:id,name,avatar'])
            ->latest()
            ->limit(5)
            ->get();

        $partner->load(['tukangProfile', 'tukangLocation']);

        return view('tukang.dashboard.index', [
            'partner'         => $partner,
            'orderStats'      => $orderStats,
            'surveyStats'     => $surveyStats,
            'earningStats'    => $earningStats,
            'totalWithdrawn'  => $totalWithdrawn,
            'availableBalance' => $availableBalance,
            'recentOrders'    => $recentOrders,
            'pendingSurveys'  => $pendingSurveys,
        ]);
    }
}
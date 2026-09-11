<?php

namespace App\Http\Controllers\Web\Admin;

use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Models\PartnerEarning;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class EarningController extends Controller
{
    // GET /admin/earnings
    public function index(Request $request): View
    {
        $query = PartnerEarning::with([
            'tukang:id,name',
            'order:id,order_number,completed_at',
        ]);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('tukang_id')) {
            $query->where('tukang_id', $request->tukang_id);
        }

        $earnings = $query->latest()->paginate($request->get('per_page', 15))->withQueryString();

        // Summary total
        $summary = PartnerEarning::selectRaw('
            SUM(CASE WHEN status = "pending"  THEN amount ELSE 0 END) as total_pending,
            SUM(CASE WHEN status = "settled"  THEN amount ELSE 0 END) as total_settled,
            SUM(CASE WHEN status = "paid"     THEN amount ELSE 0 END) as total_paid,
            SUM(platform_fee) as total_platform_fee
        ')->first();

        return view('admin.earnings.index', [
            'earnings' => $earnings,
            'summary'  => $summary,
            'filters'  => $request->only(['status', 'tukang_id']),
        ]);
    }

    // GET /admin/earnings/{earning}
    public function show(PartnerEarning $earning): View
    {
        $earning->load(['tukang:id,name,phone', 'order:id,order_number,total_price,completed_at']);

        return view('admin.earnings.show', [
            'earning' => $earning,
        ]);
    }

    // PUT /admin/earnings/{earning}/settle
    public function settle(PartnerEarning $earning): RedirectResponse
    {
        if ($earning->status !== 'pending') {
            return back()->with('error', 'Hanya earning dengan status pending yang bisa di-settle.');
        }

        $earning->update([
            'status'     => 'settled',
            'settled_at' => now(),
        ]);

        NotificationHelper::earningSettled($earning, $earning->amount);

        return back()->with('success', 'Earning berhasil di-settle. Tukang sudah bisa mencairkan.');
    }
}
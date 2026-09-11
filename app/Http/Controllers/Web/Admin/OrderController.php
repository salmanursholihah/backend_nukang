<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class OrderController extends Controller
{
    // GET /admin/orders
    public function index(Request $request): View
    {
        $query = Order::with([
            'customer:id,name,phone',
            'tukang:id,name',
            'payment:id,order_id,status,method',
        ]);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where('order_number', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $orders = $query->latest()->paginate($request->get('per_page', 15))->withQueryString();

        return view('admin.orders.index', [
            'orders'  => $orders,
            'filters' => $request->only(['status', 'search', 'date_from', 'date_to']),
        ]);
    }

    // GET /admin/orders/{order}
    public function show(Order $order): View
    {
        $order->load([
            'customer:id,name,phone,email,avatar',
            'tukang:id,name,phone,email',
            'tukang.tukangProfile:user_id,photo,rating',
            'details.service:id,name',
            'progresses',
            'payment',
            'review',
        ]);

        return view('admin.orders.show', [
            'order' => $order,
        ]);
    }

    // PUT /admin/orders/{order}/cancel
    public function cancel(Request $request, Order $order): RedirectResponse
    {
        if (in_array($order->status, ['completed', 'cancelled'])) {
            return back()->with('error', 'Order tidak bisa dibatalkan.');
        }

        $request->validate([
            'cancel_reason' => 'required|string|max:255',
        ]);

        $order->update([
            'status'        => 'cancelled',
            'cancel_reason' => $request->cancel_reason,
        ]);

        return redirect()->route('admin.orders.show', $order->id)
            ->with('success', 'Order berhasil dibatalkan oleh admin.');
    }
}

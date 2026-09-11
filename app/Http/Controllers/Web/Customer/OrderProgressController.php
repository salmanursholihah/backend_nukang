<?php

namespace App\Http\Controllers\Web\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderProgress;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderProgressController extends Controller
{
    // GET /customer/orders/{orderId}/progress
    public function index(Request $request, int $orderId): View
    {
        $order = Order::where('id', $orderId)
            ->where('customer_id', $request->user()->id)
            ->first();

        abort_unless($order, 404, 'Order tidak ditemukan.');

        $progressList = OrderProgress::where('order_id', $orderId)
            ->with('photos')
            ->orderBy('percent')
            ->orderBy('reported_at')
            ->get();

        return view('customer.orders.progress', [
            'order'         => $order,
            'progressList'  => $progressList,
            'latestPercent' => $progressList->max('percent') ?? 0,
        ]);
    }
}

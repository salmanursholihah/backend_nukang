<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderTip;
use App\Services\TipService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class TipController extends Controller
{
    // POST /api/customer/orders/{order}/tip   body: { amount }
    public function store(Request $request, Order $order): JsonResponse
    {
        $request->validate([
            'amount' => 'required|integer|min:1000|max:5000000',
        ]);

        $customer = $request->user();

        if ($order->customer_id !== $customer->id) {
            return response()->json(['status' => false, 'message' => 'Order tidak ditemukan.'], 404);
        }
        if ($order->status !== 'completed') {
            return response()->json(['status' => false, 'message' => 'Tip hanya bisa diberikan setelah pekerjaan selesai.'], 422);
        }
        if (OrderTip::where('order_id', $order->id)->where('status', 'paid')->exists()) {
            return response()->json(['status' => false, 'message' => 'Kamu sudah memberi tip untuk order ini.'], 422);
        }

        $amount = (int) $request->amount;

        // Pakai ulang tip pending dengan nominal sama (maks 1 jam) supaya tidak menumpuk transaksi.
        $tip = OrderTip::where('order_id', $order->id)
            ->where('customer_id', $customer->id)
            ->where('status', 'pending')
            ->where('amount', $amount)
            ->whereNotNull('snap_token')
            ->where('created_at', '>=', now()->subHour())
            ->latest()
            ->first();

        if (!$tip) {
            $tip = OrderTip::create([
                'order_id'    => $order->id,
                'customer_id' => $customer->id,
                'tukang_id'   => $order->tukang_id,
                'amount'      => $amount,
                'status'      => 'pending',
            ]);

            $midtransOrderId = 'TIP-' . $tip->id . '-' . time();

            Config::$serverKey    = config('midtrans.server_key');
            Config::$isProduction = config('midtrans.is_production', false);
            Config::$isSanitized  = true;
            Config::$is3ds        = true;

            $params = [
                'transaction_details' => [
                    'order_id'     => $midtransOrderId,
                    'gross_amount' => $amount,
                ],
                'item_details' => [[
                    'id'       => 'tip-' . $tip->id,
                    'price'    => $amount,
                    'quantity' => 1,
                    'name'     => 'Tip untuk tukang',
                ]],
                'customer_details' => [
                    'first_name' => $customer->name,
                    'email'      => $customer->email,
                    'phone'      => $customer->phone ?? '',
                ],
            ];

            try {
                $snapToken = Snap::getSnapToken($params);
            } catch (\Exception $e) {
                Log::error('[Tip] Gagal membuat snap token: ' . $e->getMessage());
                $tip->delete();
                return response()->json([
                    'status'  => false,
                    'message' => 'Gagal membuat pembayaran tip: ' . $e->getMessage(),
                ], 500);
            }

            $tip->update([
                'midtrans_order_id' => $midtransOrderId,
                'snap_token'        => $snapToken,
            ]);
        }

        return response()->json([
            'status'  => true,
            'message' => 'Tip siap dibayar.',
            'data'    => [
                'tip_id'     => $tip->id,
                'snap_token' => $tip->snap_token,
                'amount'     => $tip->amount,
            ],
        ]);
    }

    // GET /api/customer/orders/{order}/tip
    public function show(Request $request, Order $order): JsonResponse
    {
        if ($order->customer_id !== $request->user()->id) {
            return response()->json(['status' => false, 'message' => 'Order tidak ditemukan.'], 404);
        }

        $paid = OrderTip::where('order_id', $order->id)->where('status', 'paid')->latest()->first();

        return response()->json([
            'status' => true,
            'data'   => [
                'has_tip'  => (bool) $paid,
                'tip_id'   => $paid?->id,
                'amount'   => $paid?->amount,
                'paid_at'  => $paid?->paid_at?->toDateTimeString(),
            ],
        ]);
    }

    // GET /api/customer/tips/{tip}/sync
    // Tanya status langsung ke Midtrans (berguna kalau webhook tidak sampai ke server lokal).
    public function sync(Request $request, OrderTip $tip): JsonResponse
    {
        if ($tip->customer_id !== $request->user()->id) {
            return response()->json(['status' => false, 'message' => 'Tip tidak ditemukan.'], 404);
        }

        if ($tip->status === 'pending' && $tip->midtrans_order_id) {
            Config::$serverKey    = config('midtrans.server_key');
            Config::$isProduction = config('midtrans.is_production', false);

            try {
                $res = (object) Transaction::status($tip->midtrans_order_id);
                $tip = TipService::applyStatus(
                    $tip->id,
                    (string) ($res->transaction_status ?? 'pending'),
                    (string) ($res->fraud_status ?? 'accept'),
                ) ?? $tip;
            } catch (\Exception $e) {
                // Transaksi belum dibuka di Midtrans (404) atau jaringan bermasalah: biarkan pending.
                Log::info('[Tip] Sync belum ada hasil: ' . $e->getMessage());
            }
        }

        return response()->json([
            'status' => true,
            'data'   => [
                'tip_id' => $tip->id,
                'status' => $tip->status,
                'amount' => $tip->amount,
            ],
        ]);
    }
}

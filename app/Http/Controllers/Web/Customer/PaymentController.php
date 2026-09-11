<?php

namespace App\Http\Controllers\Web\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\SurveyRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\CoreApi;
use Midtrans\Snap;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PaymentController extends Controller
{
    // POST /customer/payments — bayar order biasa
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'order_id'        => 'required|exists:orders,id',
            'method'          => 'required|in:transfer,ewallet,qris,cash,credit_card',
            'payment_channel' => 'nullable|string|max:50',
        ]);

        $order = Order::with('payment')->find($request->order_id);

        abort_unless($order->customer_id === $request->user()->id, 404, 'Order tidak ditemukan.');

        if (!in_array($order->status, ['pending', 'accepted'])) {
            return back()->with('error', 'Order tidak bisa dibayar dengan status saat ini.');
        }

        if ($order->payment && $order->payment->status === 'paid') {
            return back()->with('error', 'Order ini sudah dibayar.');
        }

        $paymentMethod  = $request->input('method');
        $paymentChannel = $request->input('payment_channel');

        DB::beginTransaction();
        try {
            $payment = Payment::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'customer_id'     => $request->user()->id,
                    'user_id'         => $request->user()->id,
                    'amount'          => $order->total_price,
                    'method'          => $paymentMethod,
                    'payment_channel' => $paymentChannel,
                    'status'          => 'pending',
                    'type'            => 'order',
                ]
            );

            if ($paymentMethod === 'cash') {
                $payment->update(['status' => 'paid', 'paid_at' => now()]);
            }

            DB::commit();

            return redirect()->route('customer.payments.show', $payment->id)
                ->with('success', $paymentMethod === 'cash' ? 'Pembayaran cash berhasil dicatat.' : 'Pembayaran diinisiasi.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memproses pembayaran: ' . $e->getMessage());
        }
    }

    // GET /customer/payments/{payment}
    public function show(Request $request, Payment $payment): View
    {
        abort_unless($payment->customer_id === $request->user()->id, 404, 'Pembayaran tidak ditemukan.');

        if ($payment->type !== 'survey' && $payment->order_id) {
            $payment->load('order:id,order_number,status,total_price');
        }

        return view('customer.payments.show', [
            'payment' => $payment,
        ]);
    }

    // POST /customer/payments/{payment}/callback (manual confirm form)
    public function callback(Request $request, Payment $payment): RedirectResponse
    {
        $request->validate([
            'transaction_status' => 'required|string',
            'reference_id'       => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $status = match ($request->transaction_status) {
                'settlement', 'capture'    => 'paid',
                'pending'                  => 'pending',
                'deny', 'cancel', 'expire' => 'failed',
                default                    => 'pending',
            };

            $updateData = [
                'status'       => $status,
                'reference_id' => $request->reference_id,
            ];

            if ($status === 'paid') {
                $updateData['paid_at'] = now();
            }

            $payment->update($updateData);
            DB::commit();

            return back()->with('success', 'Callback berhasil diproses.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memproses callback.');
        }
    }

    // POST /customer/surveys/{survey}/payment
    public function storeSurveyFee(Request $request, $surveyId): RedirectResponse
    {
        $request->validate([
            'method'          => 'required|in:transfer,ewallet,qris,cash,credit_card',
            'payment_channel' => 'nullable|string|max:50',
        ]);

        $survey = SurveyRequest::find($surveyId);
        abort_unless($survey, 404, 'Survey tidak ditemukan.');
        abort_unless($survey->customer_id === $request->user()->id, 404, 'Survey tidak ditemukan.');

        if (!in_array($survey->status, ['approved', 'waiting_payment', 'schedule'])) {
            return back()->with('error', 'Survey belum disetujui tukang atau sudah dibayar.');
        }

        if (!$survey->survey_fee || $survey->survey_fee <= 0) {
            return back()->with('error', 'Biaya survey belum ditentukan.');
        }

        $paymentMethod  = $request->input('method');
        $paymentChannel = $request->input('payment_channel');

        DB::beginTransaction();
        try {
            $midtransOrderId = 'SURVEY-' . $survey->id . '-' . time();

            $payment = Payment::updateOrCreate(
                ['survey_id' => $survey->id],
                [
                    'customer_id'       => $request->user()->id,
                    'user_id'           => $request->user()->id,
                    'amount'            => $survey->survey_fee,
                    'method'            => $paymentMethod,
                    'payment_channel'   => $paymentChannel,
                    'status'            => 'pending',
                    'type'              => 'survey',
                    'midtrans_order_id' => $midtransOrderId,
                ]
            );

            if ($paymentMethod === 'cash') {
                $payment->update(['status' => 'paid', 'paid_at' => now()]);
                $survey->update(['status' => 'schedule']);
            }

            DB::commit();

            return redirect()->route('customer.payments.show', $payment->id)
                ->with('success', $paymentMethod === 'cash' ? 'Pembayaran cash berhasil dicatat.' : 'Pembayaran survey diinisiasi.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('storeSurveyFee error: ' . $e->getMessage());
            return back()->with('error', 'Gagal memproses pembayaran.');
        }
    }

    // POST /customer/payments/virtual-account
    public function createVirtualAccount(Request $request): RedirectResponse
    {
        $request->validate([
            'gross_amount' => 'required|numeric|min:10000',
            'bank'         => 'required|in:bca,bni,bri,mandiri,permata,cimb',
            'items'        => 'required|array',
            'payment_id'   => 'required|exists:payments,id',
        ]);

        $payment = Payment::find($request->payment_id);

        abort_unless($payment->customer_id === $request->user()->id, 403, 'Akses ditolak.');

        $orderId = $payment->midtrans_order_id;

        if (!$orderId) {
            $orderId = 'ORDER-' . strtoupper(Str::random(8)) . '-' . time();
            $payment->update(['midtrans_order_id' => $orderId]);
        }

        Config::$serverKey    = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized  = config('midtrans.is_sanitized');
        Config::$is3ds        = config('midtrans.is_3ds');

        $user = $request->user();

        $params = [
            'payment_type' => 'bank_transfer',
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => (int) $request->gross_amount,
            ],
            'bank_transfer' => ['bank' => $request->bank],
            'customer_details' => [
                'first_name' => $user->name,
                'email'      => $user->email,
                'phone'      => $user->phone ?? '',
            ],
            'item_details' => $request->items,
        ];

        if ($request->bank === 'mandiri') {
            $params['payment_type'] = 'echannel';
            $params['echannel'] = [
                'bill_info1' => 'Pembayaran',
                'bill_info2' => 'Order ' . $orderId,
            ];
            unset($params['bank_transfer']);
        }

        try {
            $response = CoreApi::charge($params);

            $vaNumber = null;
            if (isset($response->va_numbers[0]->va_number)) {
                $vaNumber = $response->va_numbers[0]->va_number;
            } elseif (isset($response->payment_code)) {
                $vaNumber = $response->payment_code;
            }

            $expiredAt = now()->addDay();
            $payment->update([
                'va_number'      => $vaNumber,
                'bank'           => $request->bank,
                'transaction_id' => $response->transaction_id ?? null,
                'expiry_time'    => $expiredAt,
            ]);

            Log::info('VA created', [
                'payment_id' => $payment->id,
                'order_id'   => $orderId,
                'va_number'  => $vaNumber,
            ]);

            return redirect()->route('customer.payments.show', $payment->id)
                ->with('success', 'Virtual account berhasil dibuat.');
        } catch (\Exception $e) {
            Log::error('createVirtualAccount error: ' . $e->getMessage());
            return back()->with('error', $e->getMessage());
        }
    }

    // GET /payment/status/{orderId} — polling / manual check page
    public function checkStatus(Request $request, $orderId): View
    {
        Config::$serverKey    = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');

        $transactionStatus = null;
        $paymentStatus      = null;

        try {
            $midtransStatus     = \Midtrans\Transaction::status($orderId);
            $transactionStatus  = $midtransStatus->transaction_status;

            if (in_array($transactionStatus, ['settlement', 'capture'])) {
                $payment = Payment::where('midtrans_order_id', $orderId)->first();
                if ($payment && $payment->status !== 'paid') {
                    $payment->update(['status' => 'paid', 'paid_at' => now()]);

                    if ($payment->type === 'survey' && $payment->survey_id) {
                        // FIX: enum status di DB adalah 'schedule' (tanpa "d")
                        SurveyRequest::find($payment->survey_id)?->update(['status' => 'schedule']);
                    }
                }
            }

            $paymentStatus = in_array($transactionStatus, ['settlement', 'capture']) ? 'paid' : $transactionStatus;
        } catch (\Exception $e) {
            $paymentStatus = 'error';
        }

        return view('customer.payments.status', [
            'orderId'            => $orderId,
            'transactionStatus'  => $transactionStatus,
            'paymentStatus'      => $paymentStatus,
        ]);
    }

    // GET /customer/orders/{order}/pay — snap page
    public function createSnap(Request $request): View|RedirectResponse
    {
        $request->validate([
            'order_id'       => 'required|integer',
            'payment_method' => 'nullable|string',
            'type'           => 'nullable|string',
        ]);

        $customer = Auth::user();

        $order = Order::with(['tukang', 'details', 'surveyRequest.surveyServices'])
            ->findOrFail($request->order_id);

        abort_unless($order->customer_id === $customer->id, 403, 'Unauthorized');

        if (!in_array($order->status, ['pending', 'accepted'])) {
            return back()->with('error', 'Order tidak bisa dibayar dengan status: ' . $order->status);
        }

        $payment = Payment::firstOrCreate(
            ['order_id' => $order->id, 'status' => 'pending'],
            [
                'amount' => $order->total_price,
                'method' => $request->payment_method ?? 'midtrans',
                'type'   => $request->type ?? 'order',
            ]
        );

        if (!$payment->snap_token || $payment->wasRecentlyCreated) {
            Config::$serverKey    = config('midtrans.server_key');
            Config::$isProduction = config('midtrans.is_production', false);
            Config::$isSanitized  = true;
            Config::$is3ds        = true;

            $params = [
                'transaction_details' => [
                    'order_id'     => 'PAY-' . $payment->id . '-' . time(),
                    'gross_amount' => (int) $order->total_price,
                ],
                'customer_details' => [
                    'first_name' => $customer->name,
                    'email'      => $customer->email,
                    'phone'      => $customer->phone ?? '',
                ],
            ];

    try {
    $snapToken = Snap::getSnapToken($params);
    $payment->update([
        'snap_token'        => $snapToken,
        'midtrans_order_id' => $params['transaction_details']['order_id'],
    ]);
} catch (\Exception $e) {
                Log::error('createSnap Midtrans error: ' . $e->getMessage());
                return back()->with('error', 'Gagal membuat snap token: ' . $e->getMessage());
            }
        }

        return view('customer.payments.snap', [
            'order'   => $order,
            'payment' => $payment,
        ]);
    }

        // POST /webhooks/midtrans — server-to-server notification dari Midtrans (tanpa auth)
    // Daftarkan URL publik endpoint ini di Midtrans Dashboard sandbox:
    // Settings → Configuration → Payment Notification URL
    public function notificationHandler(Request $request)
    {
        Config::$serverKey    = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production', false);
        Config::$isSanitized  = config('midtrans.is_sanitized', true);
        Config::$is3ds        = config('midtrans.is_3ds', true);

        try {
            $notif = new \Midtrans\Notification();
        } catch (\Exception $e) {
            Log::error('Midtrans notification: gagal parsing/verifikasi', [
                'message' => $e->getMessage(),
                'payload' => $request->all(),
            ]);
            return response()->json(['message' => 'Invalid notification'], 400);
        }

        $orderId           = $notif->order_id;
        $transactionStatus = $notif->transaction_status;
        $fraudStatus       = $notif->fraud_status ?? null;

        Log::info('Midtrans notification received', [
            'order_id'           => $orderId,
            'transaction_status' => $transactionStatus,
            'fraud_status'       => $fraudStatus,
        ]);

        // midtrans_order_id disimpan saat createVirtualAccount()/createSnap() dipanggil
        $payment = Payment::where('midtrans_order_id', $orderId)->first();

        if (!$payment) {
            Log::warning('Midtrans notification: payment tidak ditemukan', ['order_id' => $orderId]);
            return response()->json(['message' => 'Payment not found'], 404);
        }

        $newStatus = match (true) {
            in_array($transactionStatus, ['capture', 'settlement']) && $fraudStatus !== 'challenge' => 'paid',
            $transactionStatus === 'pending' => 'pending',
            in_array($transactionStatus, ['deny', 'cancel', 'expire']) => 'failed',
            default => $payment->status,
        };

        DB::beginTransaction();
        try {
            $updateData = ['status' => $newStatus];
            if ($newStatus === 'paid' && !$payment->paid_at) {
                $updateData['paid_at'] = now();
            }
            $payment->update($updateData);

            if ($newStatus === 'paid') {
                if ($payment->type === 'order' && $payment->order_id) {
                    Order::where('id', $payment->order_id)
                        ->where('status', 'pending')
                        ->update(['status' => 'accepted']);
                } elseif ($payment->type === 'survey' && $payment->survey_id) {
                    // FIX: enum status di DB adalah 'schedule' (tanpa "d")
                    SurveyRequest::find($payment->survey_id)?->update(['status' => 'schedule']);
                }
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Midtrans notification: gagal update status', [
                'payment_id' => $payment->id,
                'message'    => $e->getMessage(),
            ]);
            return response()->json(['message' => 'Internal error'], 500);
        }

        return response()->json(['message' => 'OK']);
    }
}
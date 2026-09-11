<?php

namespace App\Http\Controllers\Web\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Service;
use App\Models\SurveyRequest;
use App\Models\TukangProfile;
use App\Models\UserNotification;
use App\Traits\ImageUploadTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class OrderController extends Controller
{
    use ImageUploadTrait;

    // GET /customer/orders
    public function index(Request $request): View
    {
        $query = Order::with([
            'tukang:id,name,avatar',
            'tukang.tukangProfile:user_id,photo,rating,is_verified',
            'details.service:id,name,thumbnail',
            'payment:id,order_id,status,method,amount',
        ])->where('customer_id', $request->user()->id);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->latest()->paginate($request->get('per_page', 10))->withQueryString();

        return view('customer.orders.index', [
            'orders' => $orders,
        ]);
    }

    // GET /customer/orders/create
    public function create(Request $request): View
    {
        return view('customer.orders.create', [
            'services' => Service::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    // POST /customer/orders
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'tukang_id'          => 'required|exists:users,id',
            'address'            => 'required|string',
            'latitude'           => 'required|numeric',
            'longitude'          => 'required|numeric',
            'service_date'       => 'required|date|after:now',
            'notes'              => 'nullable|string',
            'items'              => 'required|array|min:1',
            'items.*.service_id' => 'required|exists:services,id',
            'items.*.qty'        => 'required|integer|min:1',
        ]);

        $tukangProfile = TukangProfile::where('user_id', $request->tukang_id)
            ->where('is_available', true)
            ->where('is_verified', true)
            ->first();

        if (!$tukangProfile) {
            return back()->withInput()->with('error', 'Tukang tidak tersedia saat ini.');
        }

        DB::beginTransaction();
        try {
            $subtotal   = 0;
            $orderItems = [];

            foreach ($request->items as $item) {
                $service = Service::find($item['service_id']);

                if (!$service || !$service->is_active) {
                    return back()->withInput()->with('error', "Service '{$service?->name}' tidak tersedia.");
                }

                $tukangService = DB::table('tukang_services')
                    ->where('tukang_id', $request->tukang_id)
                    ->where('service_id', $item['service_id'])
                    ->first();

                $price        = $tukangService?->custom_price ?? $service->base_price ?? 0;
                $itemSubtotal = $price * $item['qty'];
                $subtotal    += $itemSubtotal;

                $orderItems[] = [
                    'service_id'   => $service->id,
                    'service_name' => $service->name,
                    'price'        => $price,
                    'qty'          => $item['qty'],
                    'subtotal'     => $itemSubtotal,
                ];
            }

            $serviceFee = $subtotal * 0.10;
            $totalPrice = $subtotal + $serviceFee;

            $order = Order::create([
                'customer_id'  => $request->user()->id,
                'tukang_id'    => $request->tukang_id,
                'address'      => $request->address,
                'latitude'     => $request->latitude,
                'longitude'    => $request->longitude,
                'service_date' => $request->service_date,
                'notes'        => $request->notes,
                'subtotal'     => $subtotal,
                'service_fee'  => $serviceFee,
                'total_price'  => $totalPrice,
                'status'       => 'pending',
            ]);

            foreach ($orderItems as $item) {
                OrderDetail::create(array_merge(['order_id' => $order->id], $item));
            }

            DB::commit();

            return redirect()->route('customer.orders.show', $order->id)
                ->with('success', 'Order berhasil dibuat. Menunggu konfirmasi tukang.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal membuat order: ' . $e->getMessage());
        }
    }

    // GET /customer/orders/{order}
    public function show(Request $request, Order $order): View
    {
        abort_unless($order->customer_id === $request->user()->id, 404, 'Order tidak ditemukan.');

        $order->load([
            'tukang:id,name,avatar',
            'tukang.tukangProfile:user_id,photo,rating,is_verified,city',
            'tukang.tukangLocation:tukang_id,latitude,longitude,is_online',
            'details.service:id,name,thumbnail',
            'progresses',
            'payment',
            'review',
        ]);

        return view('customer.orders.show', [
            'order' => $order,
        ]);
    }

    // DELETE /customer/orders/{order}
    public function cancel(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->customer_id === $request->user()->id, 404, 'Order tidak ditemukan.');

        if (!in_array($order->status, ['pending', 'accepted'])) {
            return back()->with('error', 'Order tidak bisa dibatalkan karena sudah dalam proses pengerjaan.');
        }

        $request->validate([
            'cancel_reason' => 'required|string|max:255',
        ]);

        $order->update([
            'status'        => 'cancelled',
            'cancel_reason' => $request->cancel_reason,
        ]);

        return redirect()->route('customer.orders.index')
            ->with('success', 'Order berhasil dibatalkan.');
    }

    // GET /customer/orders/{order}/progresses
    public function progresses(Request $request, Order $order): View
    {
        abort_unless($order->customer_id === $request->user()->id, 404, 'Order tidak ditemukan.');

        $order->load('progresses');

        return view('customer.orders.progresses', [
            'order' => $order,
        ]);
    }

    // GET /customer/orders/{order}/payment
    public function paymentDetail(Request $request, Order $order): View
    {
        abort_unless($order->customer_id === $request->user()->id, 404, 'Order tidak ditemukan.');

        $order->load('payment');

        return view('customer.orders.payment', [
            'order' => $order,
        ]);
    }

    // POST /customer/orders/booking
    public function createBooking(Request $request): RedirectResponse
    {
        $request->validate([
            'survey_id' => 'required|integer|exists:survey_requests,id',
        ]);

        $survey = SurveyRequest::where('id', $request->survey_id)
            ->where('customer_id', $request->user()->id)
            ->first();

        abort_unless($survey, 404, 'Survey tidak ditemukan.');

        if ($survey->status !== 'approved') {
            return back()->with('error', "Survey belum disetujui. Status saat ini: '{$survey->status}'");
        }

        $existingOrder = Order::where('survey_request_id', $survey->id)->first();
        if ($existingOrder) {
            return redirect()->route('customer.orders.show', $existingOrder->id)
                ->with('success', 'Order sudah dibuat sebelumnya.');
        }

        DB::beginTransaction();
        try {
            $surveyServices = $survey->surveyServices()->get();
            $subtotal       = $surveyServices->sum(fn($ss) => ($ss->estimated_price ?? 0) * $ss->qty);
            $serviceFee     = $subtotal * 0.10;
            $totalPrice     = $subtotal + $serviceFee;

            $order = Order::create([
                'customer_id'       => $survey->customer_id,
                'tukang_id'         => $survey->tukang_id,
                'survey_request_id' => $survey->id,
                'address'           => $survey->address,
                'latitude'          => $survey->latitude,
                'longitude'         => $survey->longitude,
                'service_date'      => $survey->survey_date,
                'subtotal'          => $subtotal,
                'service_fee'       => $serviceFee,
                'total_price'       => $totalPrice,
                'status'            => 'pending',
            ]);

            foreach ($surveyServices as $ss) {
                OrderDetail::create([
                    'order_id'     => $order->id,
                    'service_id'   => $ss->service_id,
                    'service_name' => $ss->service_name,
                    'price'        => $ss->estimated_price ?? 0,
                    'qty'          => $ss->qty,
                    'subtotal'     => ($ss->estimated_price ?? 0) * $ss->qty,
                ]);
            }

            UserNotification::send(
                userId: $survey->tukang_id,
                title: 'Order Booking Dibuat',
                body: 'Customer telah membuat order dari survey. Silakan tunggu pembayaran.',
                type: 'order',
                notifiable: $order,
                data: [
                    'order_id'     => $order->id,
                    'order_number' => $order->order_number,
                    'total_price'  => (string) $totalPrice,
                ],
            );

            DB::commit();

            return redirect()->route('customer.orders.show', $order->id)
                ->with('success', 'Order berhasil dibuat.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal membuat order dari survey: ' . $e->getMessage());
        }
    }

    // GET /customer/orders/{id}/booking-detail
    public function getBookingDetail(int $id): View
    {
        $order = Order::with(['details', 'tukang:id,name,avatar', 'surveyRequest'])
            ->where('id', $id)
            ->where('customer_id', auth()->id())
            ->first();

        abort_unless($order, 404, 'Order tidak ditemukan.');

        return view('customer.orders.booking-detail', [
            'order' => $order,
        ]);
    }
}

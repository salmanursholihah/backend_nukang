<?php

namespace App\Http\Controllers\Web\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Service;
use App\Models\SurveyRequest;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class SurveyRequestController extends Controller
{
    // GET /customer/survey-requests
    public function index(Request $request): View
    {
        $query = SurveyRequest::with([
            'tukang:id,name,avatar',
            'tukang.tukangProfile:user_id,photo,rating,is_verified',
            'service:id,name,thumbnail',
            'surveyServices.service:id,name',
        ])->where('customer_id', $request->user()->id);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $surveys = $query->latest()->paginate($request->get('per_page', 10))->withQueryString();

        return view('customer.surveys.index', [
            'surveys' => $surveys,
        ]);
    }

    // GET /customer/survey-requests/create
    public function create(Request $request): View
    {
        $tukangId = $request->query('tukang_id');

        // Kalau datang dari halaman tukang tertentu, tampilkan hanya layanan yang dia
        // tawarkan (lewat tabel pivot tukang_services), supaya customer tidak bisa
        // request survey untuk layanan yang tidak dilayani tukang tersebut.
        $services = $tukangId
            ? Service::whereHas('tukangs', fn($q) => $q->where('users.id', $tukangId))
                ->where('is_active', true)
                ->orderBy('name')
                ->get()
            : Service::where('is_active', true)->orderBy('name')->get();

        return view('customer.surveys.create', [
            'services' => $services,
        ]);
    }

    // POST /customer/survey-requests
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'tukang_id'   => 'required|exists:users,id',
            'service_id'  => 'required|exists:services,id',
            'address'     => 'required|string',
            'latitude'    => 'required|numeric',
            'longitude'   => 'required|numeric',
            'survey_date' => 'required|date|after:now',
            'notes'       => 'nullable|string',
        ]);

        $canDo = DB::table('tukang_services')
            ->where('tukang_id', $request->tukang_id)
            ->where('service_id', $request->service_id)
            ->exists();

        if (!$canDo) {
            return back()->withInput()->with('error', 'Tukang ini tidak melayani service yang dipilih.');
        }

        $exists = SurveyRequest::where('customer_id', $request->user()->id)
            ->where('tukang_id', $request->tukang_id)
            ->where('service_id', $request->service_id)
            ->whereNotIn('status', ['rejected', 'cancelled', 'approved'])
            ->exists();

        if ($exists) {
            return back()->withInput()->with('error', 'Kamu sudah memiliki survey aktif untuk tukang dan service ini.');
        }

        $survey = SurveyRequest::create([
            'customer_id' => $request->user()->id,
            'tukang_id'   => $request->tukang_id,
            'service_id'  => $request->service_id,
            'address'     => $request->address,
            'latitude'    => $request->latitude,
            'longitude'   => $request->longitude,
            'survey_date' => $request->survey_date,
            'notes'       => $request->notes,
            'status'      => 'requested',
        ]);

        $survey->load(['tukang:id,name,avatar', 'tukang.tukangProfile:user_id,photo,rating', 'service:id,name,thumbnail']);

        UserNotification::send(
            userId: $request->tukang_id,
            title: 'Permintaan Survey Baru 📋',
            body: "Ada permintaan survey dari {$request->user()->name} untuk layanan {$survey->service->name}.",
            type: 'survey',
            notifiable: $survey,
            data: [
                'survey_id'     => $survey->id,
                'customer_name' => $request->user()->name,
                'service_name'  => $survey->service->name,
                'address'       => $survey->address,
                'survey_date'   => $survey->survey_date?->toDateTimeString(),
                'status'        => 'requested',
            ],
        );

        return redirect()->route('customer.surveys.show', $survey->id)
            ->with('success', 'Permintaan survey berhasil dikirim. Menunggu konfirmasi tukang.');
    }

    // GET /customer/survey-requests/{survey}
    public function show(Request $request, SurveyRequest $survey): View
    {
        abort_unless($survey->customer_id === $request->user()->id, 404, 'Survey tidak ditemukan.');

        $survey->load([
            'tukang:id,name,avatar',
            'tukang.tukangProfile:user_id,photo,rating,is_verified,city',
            'tukang.tukangLocation:tukang_id,latitude,longitude,is_online',
            'service:id,name,thumbnail,description',
            'surveyServices.service:id,name,unit',
            'order:id,order_number,status',
        ]);

        return view('customer.surveys.show', [
            'survey' => $survey,
        ]);
    }

    // PUT /customer/survey-requests/{survey}/approve
    // Ini SATU-SATUNYA jalur "customer setuju dengan estimasi" yang benar-benar
    // berfungsi — dipanggil setelah tukang selesai survey lokasi dan input
    // estimasi harga (status survey_priced). Menyetujui di sini otomatis
    // membuat Order dari estimasi tukang.
    public function approve(Request $request, SurveyRequest $survey): RedirectResponse
    {
        abort_unless($survey->customer_id === $request->user()->id, 404, 'Survey tidak ditemukan.');

        if ($survey->status === 'approved') {
            $existingOrder = Order::where('survey_request_id', $survey->id)->first();
            if ($existingOrder) {
                return redirect()->route('customer.orders.show', $existingOrder->id)
                    ->with('success', 'Estimasi sudah disetujui sebelumnya.');
            }
        }

        if ($survey->status !== 'survey_priced') {
            return back()->with('error', 'Survey belum memiliki estimasi harga dari tukang.');
        }

        DB::beginTransaction();
        try {
            $survey->update(['status' => 'approved']);

            $surveyServices = $survey->surveyServices()->with('service')->get();

            $subtotal   = $surveyServices->sum(fn($ss) => ($ss->estimated_price ?? 0) * $ss->qty);
            $serviceFee = $subtotal * 0.1;
            $totalPrice = $subtotal + $serviceFee;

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
                title: 'Estimasi Disetujui! ✅',
                body: "{$request->user()->name} menyetujui estimasimu. Order #{$order->order_number} telah dibuat.",
                type: 'order',
                notifiable: $order,
                data: [
                    'order_id'      => $order->id,
                    'order_number'  => $order->order_number,
                    'total_price'   => (string) $order->total_price,
                    'customer_name' => $request->user()->name,
                    'status'        => 'pending',
                ],
            );

            UserNotification::send(
                userId: $survey->customer_id,
                title: 'Order Berhasil Dibuat! 🎊',
                body: "Order #{$order->order_number} senilai Rp " . number_format($totalPrice, 0, ',', '.') . ' berhasil dibuat. Segera lakukan pembayaran.',
                type: 'order_created',
                notifiable: $order,
                data: [
                    'order_id'     => $order->id,
                    'order_number' => $order->order_number,
                    'total_price'  => (string) $totalPrice,
                    'status'       => 'pending',
                ],
            );

            DB::commit();

            return redirect()->route('customer.orders.show', $order->id)
                ->with('success', 'Estimasi disetujui. Order berhasil dibuat!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal membuat order dari survey: ' . $e->getMessage());
        }
    }

    // DELETE /customer/survey-requests/{survey}
    public function cancel(Request $request, SurveyRequest $survey): RedirectResponse
    {
        abort_unless($survey->customer_id === $request->user()->id, 404, 'Survey tidak ditemukan.');

        if (in_array($survey->status, ['approved', 'cancelled'])) {
            return back()->with('error', 'Survey tidak bisa dibatalkan.');
        }

        $survey->update(['status' => 'cancelled']);
        $survey->load(['service']);

        UserNotification::send(
            userId: $survey->tukang_id,
            title: 'Survey Dibatalkan',
            body: "{$request->user()->name} membatalkan permintaan survey untuk layanan {$survey->service?->name}.",
            type: 'survey',
            notifiable: $survey,
            data: [
                'survey_id'     => $survey->id,
                'customer_name' => $request->user()->name,
                'service_name'  => $survey->service?->name ?? '',
                'status'        => 'cancelled',
            ],
        );

        return redirect()->route('customer.surveys.index')
            ->with('success', 'Survey berhasil dibatalkan.');
    }

    // NOTE: method approveEstimation() dan rejectEstimation() sudah DIHAPUS dari sini.
    // Keduanya sebelumnya menulis status 'estimation_sent' / 'estimation_approved' /
    // 'estimation_rejected' yang TIDAK ADA di enum kolom survey_requests.status
    // (lihat migration: requested, accepted, rejected, on_survey, survey_priced,
    // approved, cancelled, pending, confirmed, schedule, done) — akan selalu gagal
    // dengan error "Data truncated for column 'status'" persis seperti bug
    // finishSurvey() yang sudah diperbaiki sebelumnya. Keduanya juga query kolom
    // 'user_id' yang salah (seharusnya 'customer_id').
    //
    // Method approve() di atas sudah menjadi satu-satunya jalur yang benar untuk
    // "customer menyetujui estimasi tukang" — jangan panggil route
    // customer.surveys.estimation.approve / .reject dari Blade manapun.



    // PUT /customer/survey-requests/{survey}/reject-estimation
// Customer menolak HARGA yang diajukan tukang tanpa membatalkan seluruh
// permintaan survey secara diam-diam seperti cancel().
public function rejectEstimation(Request $request, SurveyRequest $survey): RedirectResponse
{
    abort_unless($survey->customer_id === $request->user()->id, 404, 'Survey tidak ditemukan.');

    $request->validate([
        'reason' => 'nullable|string|max:500',
    ]);

    if ($survey->status !== 'survey_priced') {
        return back()->with('error', 'Survey belum memiliki estimasi harga dari tukang, atau estimasi sudah diproses.');
    }

    $survey->update([
        'status'          => 'estimation_rejected',
        'rejection_notes' => $request->reason,
    ]);
    $survey->load(['service']);

    UserNotification::send(
        userId: $survey->tukang_id,
        title: 'Estimasi Ditolak',
        body: "{$request->user()->name} menolak estimasi harga untuk layanan {$survey->service?->name}." .
            ($request->reason ? " Alasan: {$request->reason}" : ''),
        type: 'survey',
        notifiable: $survey,
        data: [
            'survey_id'     => $survey->id,
            'customer_name' => $request->user()->name,
            'service_name'  => $survey->service?->name ?? '',
            'status'        => 'estimation_rejected',
        ],
    );

    return redirect()->route('customer.surveys.index')
        ->with('success', 'Estimasi ditolak. Kamu bisa mengajukan survey baru ke tukang lain jika perlu.');
}
}
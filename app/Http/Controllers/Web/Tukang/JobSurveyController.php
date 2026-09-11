<?php

namespace App\Http\Controllers\Web\Tukang;

use App\Http\Controllers\Controller;
use App\Models\SurveyRequest;
use App\Models\SurveyRequestService;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class JobSurveyController extends Controller
{
    // GET /tukang/surveys
    public function index(Request $request): View
    {
        $query = SurveyRequest::with([
            'customer:id,name,avatar',
            'service:id,name,thumbnail',
        ])->where('tukang_id', $request->user()->id);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $surveys = $query->latest()->paginate($request->get('per_page', 20))->withQueryString();

        return view('tukang.surveys.index', [
            'surveys' => $surveys,
        ]);
    }

    // GET /tukang/surveys/{survey}
    public function show(Request $request, SurveyRequest $survey): View
    {
        abort_unless($survey->tukang_id === $request->user()->id, 404, 'Survey tidak ditemukan.');

        $survey->load([
            'customer:id,name,avatar,phone',
            'service:id,name,thumbnail,description',
            'surveyServices.service:id,name,unit',
            'order:id,order_number,status',
        ]);

        return view('tukang.surveys.show', [
            'survey' => $survey,
        ]);
    }

    // PUT /tukang/surveys/{survey}/accept
    public function accept(Request $request, SurveyRequest $survey): RedirectResponse
    {
        abort_unless($survey->tukang_id === $request->user()->id, 404, 'Survey tidak ditemukan.');

        if ($survey->status !== 'requested') {
            return back()->with('error', 'Survey tidak bisa diterima (status: ' . $survey->status . ').');
        }

        $survey->update(['status' => 'accepted']);
        $survey->load(['service', 'customer']);

        UserNotification::create([
            'user_id'         => $survey->customer_id,
            'type'            => 'survey_approved',
            'title'           => 'Survey Diterima! 🎉',
            'body'            => "Tukang {$request->user()->name} telah menerima permintaan surveymu.",
            'notifiable_type' => SurveyRequest::class,
            'notifiable_id'   => $survey->id,
            'data'            => json_encode([
                'survey_id'    => $survey->id,
                'tukang_name'  => $request->user()->name,
                'service_name' => $survey->service?->name ?? '',
                'address'      => $survey->address,
                'status'       => 'accepted',
            ]),
            'is_read' => false,
        ]);

        return redirect()->route('tukang.surveys.show', $survey->id)
            ->with('success', 'Survey berhasil diterima.');
    }

    // PUT /tukang/surveys/{survey}/reject
    public function reject(Request $request, SurveyRequest $survey): RedirectResponse
    {
        $request->validate([
            'reason' => 'nullable|string|max:500',
        ]);

        abort_unless($survey->tukang_id === $request->user()->id, 404, 'Survey tidak ditemukan.');

        if (!in_array($survey->status, ['requested', 'accepted'])) {
            return back()->with('error', 'Survey tidak bisa ditolak pada status ini (' . $survey->status . ').');
        }

        $survey->update([
            'status'       => 'rejected',
            'tukang_notes' => $request->reason,
        ]);
        $survey->load(['service']);

        UserNotification::create([
            'user_id'         => $survey->customer_id,
            'type'            => 'survey_rejected',
            'title'           => 'Survey Ditolak',
            'body'            => "Maaf, tukang {$request->user()->name} tidak bisa menerima surveymu" .
                ($request->reason ? ". Alasan: {$request->reason}" : '.'),
            'notifiable_type' => SurveyRequest::class,
            'notifiable_id'   => $survey->id,
            'data'            => json_encode(['survey_id' => $survey->id, 'status' => 'rejected']),
            'is_read'         => false,
        ]);

        return redirect()->route('tukang.surveys.index')
            ->with('success', 'Survey berhasil ditolak.');
    }

    // PUT /tukang/surveys/{survey}/approve
    public function approve(Request $request, SurveyRequest $survey): RedirectResponse
    {
        abort_unless($survey->tukang_id === $request->user()->id, 404, 'Survey tidak ditemukan.');

        if ($survey->status !== 'accepted') {
            return back()->with('error', 'Survey tidak bisa diapprove (status: ' . $survey->status . ').');
        }

        $request->validate([
            'survey_fee'   => 'required|numeric|min:0',
            'tukang_notes' => 'nullable|string|max:500',
        ]);

        $survey->update([
            'status'       => 'approved',
            'survey_fee'   => $request->survey_fee,
            'tukang_notes' => $request->tukang_notes,
        ]);
        $survey->load(['service', 'customer']);

        UserNotification::create([
            'user_id'         => $survey->customer_id,
            'type'            => 'survey_approved',
            'title'           => 'Survey Diapprove 🎉',
            'body'            => "Tukang {$request->user()->name} menerima surveymu. "
                . "Biaya kunjungan survey: Rp " . number_format($request->survey_fee, 0, ',', '.') . ".",
            'notifiable_type' => SurveyRequest::class,
            'notifiable_id'   => $survey->id,
            'data'            => json_encode([
                'survey_id'    => $survey->id,
                'tukang_name'  => $request->user()->name,
                'service_name' => $survey->service?->name ?? '',
                'address'      => $survey->address,
                'survey_date'  => $survey->survey_date?->toDateTimeString(),
                'survey_fee'   => (float) $request->survey_fee,
                'status'       => 'approved',
            ]),
            'is_read' => false,
        ]);

        return redirect()->route('tukang.surveys.show', $survey->id)
            ->with('success', 'Survey berhasil diapprove. Customer akan diminta membayar biaya survey.');
    }

    // PATCH /tukang/surveys/{id}/start
    public function startSurvey(Request $request, $id): RedirectResponse
    {
        $survey = SurveyRequest::where('tukang_id', $request->user()->id)->findOrFail($id);

        $allowedStatuses = ['scheduled', 'schedule', 'approved'];

        if (!in_array($survey->status, $allowedStatuses)) {
            return back()->with('error', 'Survey tidak bisa dimulai (status: ' . $survey->status . ').');
        }

        $survey->update(['status' => 'on_survey']);

        return redirect()->route('tukang.surveys.show', $survey->id)
            ->with('success', 'Survey dimulai. Selamat bekerja!');
    }

    // PATCH /tukang/surveys/{id}/finish
    public function finishSurvey(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'tukang_notes' => 'nullable|string|max:1000',
        ]);

        $survey = SurveyRequest::where('tukang_id', $request->user()->id)->findOrFail($id);

        if ($survey->status !== 'on_survey') {
            return back()->with('error', 'Survey tidak bisa diselesaikan (status: ' . $survey->status . ').');
        }

$updateData = ['status' => 'done'];
        if ($request->filled('tukang_notes')) {
            $updateData['tukang_notes'] = $request->tukang_notes;
        }

        $survey->update($updateData);

        UserNotification::create([
            'user_id'         => $survey->customer_id,
            'type'            => 'survey_completed',
            'title'           => 'Survey Selesai ✅',
            'body'            => 'Partner telah selesai melakukan survey. Estimasi biaya akan segera dikirimkan.',
            'notifiable_type' => SurveyRequest::class,
            'notifiable_id'   => $survey->id,
            'data'            => json_encode(['survey_id' => $survey->id]),
            'is_read'         => false,
        ]);

        return redirect()->route('tukang.surveys.show', $survey->id)
            ->with('success', 'Survey selesai! Silakan input estimasi pekerjaan.');
    }

    // GET /tukang/surveys/{survey}/price (form)
    public function editPrice(Request $request, SurveyRequest $survey): View
    {
        abort_unless($survey->tukang_id === $request->user()->id, 404, 'Survey tidak ditemukan.');

        return view('tukang.surveys.price', [
            'survey' => $survey,
        ]);
    }

    // PUT /tukang/surveys/{survey}/set-price
    public function setPrice(Request $request, SurveyRequest $survey): RedirectResponse
    {
        $request->validate([
            'damage_description'         => 'nullable|string|max:2000',
            'materials_needed'           => 'nullable|string|max:2000',
            'survey_fee'                 => 'nullable|numeric|min:0',
            'estimated_days'             => 'nullable|integer|min:1',
            'tukang_notes'               => 'nullable|string|max:1000',
            'labor_cost'                 => 'nullable|numeric|min:0',
            'material_cost'              => 'nullable|numeric|min:0',
            'estimated_price'            => 'nullable|numeric|min:0',
            'services'                   => 'required|array|min:1',
            'services.*.service_id'      => 'required|integer|min:1',
            'services.*.service_name'    => 'required|string',
            'services.*.estimated_price' => 'required|numeric|min:0',
            'services.*.qty'             => 'required|integer|min:1',
            'services.*.notes'           => 'nullable|string',
        ]);

        abort_unless($survey->tukang_id === $request->user()->id, 404, 'Survey tidak ditemukan.');

        // FIX: tambah 'estimation_rejected' — status ini yang di-set rejectEstimation()
        // saat customer menolak, dan tukang HARUS bisa merevisi estimasi dari status ini.
        // Tanpa ini, alur "tukang isi estimasi → customer tolak → tukang revisi" buntu total.
        $allowedStatuses = ['done', 'on_survey', 'approved', 'scheduled', 'schedule', 'estimation_rejected'];

        if (!in_array($survey->status, $allowedStatuses)) {
            return back()->withInput()->with('error', 'Survey belum bisa diisi estimasi (status: ' . $survey->status . ').');
        }

        // FIX: cegah tukang mengubah estimasi lagi kalau customer SUDAH approve dan
        // Order sudah terbentuk dari survey ini — di titik itu harga sudah final/dibayar.
        if ($survey->order()->exists()) {
            return back()->withInput()->with('error', 'Estimasi tidak bisa diubah lagi karena customer sudah menyetujuinya dan Order sudah dibuat.');
        }

        DB::beginTransaction();
        try {
            $totalEstimated = collect($request->services)
                ->sum(fn($s) => ($s['estimated_price'] ?? 0) * ($s['qty'] ?? 1));

            $finalEstimated = $request->filled('estimated_price')
                ? (float) $request->estimated_price
                : $totalEstimated;

            $updateData = [
                'status'          => 'survey_priced',
                'estimated_price' => $finalEstimated,
                'estimated_days'  => $request->estimated_days,
                'tukang_notes'    => $request->tukang_notes,
            ];

            if ($request->filled('damage_description')) {
                $updateData['damage_description'] = $request->damage_description;
            }
            if ($request->filled('survey_fee')) {
                $updateData['survey_fee'] = $request->survey_fee;
            }
            if ($request->filled('labor_cost')) {
                $col = Schema::hasColumn('survey_requests', 'labor_cost')
                    ? 'labor_cost'
                    : (Schema::hasColumn('survey_requests', 'service_cost') ? 'service_cost' : null);
                if ($col) $updateData[$col] = $request->labor_cost;
            }
            if ($request->filled('material_cost') && Schema::hasColumn('survey_requests', 'material_cost')) {
                $updateData['material_cost'] = $request->material_cost;
            }

            $survey->update($updateData);
            $survey->surveyServices()->delete();

            $hasSubtotal = Schema::hasColumn('survey_request_services', 'subtotal');

            foreach ($request->services as $item) {
                $subtotal = ($item['estimated_price'] ?? 0) * ($item['qty'] ?? 1);

                $createData = [
                    'survey_request_id' => $survey->id,
                    'service_id'        => $item['service_id'],
                    'service_name'      => $item['service_name'],
                    'estimated_price'   => $item['estimated_price'],
                    'qty'               => $item['qty'],
                    'notes'             => $item['notes'] ?? null,
                ];

                if ($hasSubtotal) {
                    $createData['subtotal'] = $subtotal;
                }

                SurveyRequestService::create($createData);
            }

            $survey->load(['customer', 'service', 'surveyServices']);

            UserNotification::create([
                'user_id'         => $survey->customer_id,
                'type'            => 'survey_priced',
                'title'           => 'Laporan Survey Tersedia 📋',
                'body'            => "Tukang {$request->user()->name} telah menyelesaikan survey dan mengirim estimasi harga. Silakan cek dan putuskan!",
                'notifiable_type' => SurveyRequest::class,
                'notifiable_id'   => $survey->id,
                'data'            => json_encode([
                    'survey_id'          => $survey->id,
                    'tukang_name'        => $request->user()->name,
                    'service_name'       => $survey->service?->name ?? '',
                    'address'            => $survey->address,
                    'damage_description' => $request->damage_description ?? '',
                    'estimated_price'    => (float) $finalEstimated,
                    'estimated_days'     => $request->estimated_days ? (int) $request->estimated_days : null,
                    'tukang_notes'       => $request->tukang_notes ?? '',
                    'status'             => 'survey_priced',
                ]),
                'is_read' => false,
            ]);

            DB::commit();

            return redirect()->route('tukang.surveys.show', $survey->id)
                ->with('success', 'Laporan survey dan estimasi harga berhasil dikirim ke customer.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal menyimpan laporan survey: ' . $e->getMessage());
        }
    }
}
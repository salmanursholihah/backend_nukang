<?php

namespace App\Http\Controllers\Web\Tukang;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderProgress;
use App\Models\OrderProgressPhoto;
use App\Models\PartnerEarning;
use App\Models\UserNotification;
use App\Traits\ImageUploadTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class JobOrderController extends Controller
{
    use ImageUploadTrait;

    // GET /tukang/orders
    public function index(Request $request): View
    {
        $query = Order::with([
            'customer:id,name,avatar',
            'details.service:id,name,thumbnail',
            'payment:id,order_id,status,method',
        ])->where('tukang_id', $request->user()->id);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->latest()->paginate($request->get('per_page', 10))->withQueryString();

        return view('tukang.orders.index', [
            'orders'  => $orders,
            'summary' => $this->getStatusSummary($request->user()->id),
        ]);
    }

    // GET /tukang/orders/{order}
    public function show(Request $request, Order $order): View
    {
        abort_unless($order->tukang_id === $request->user()->id, 404, 'Order tidak ditemukan.');

        $order->load([
            'customer:id,name,avatar,phone',
            'details.service:id,name,thumbnail,unit',
            'progresses.photos',
            'payment:id,order_id,status,method,paid_at',
            'review:id,order_id,rating,comment,tags',
        ]);

        return view('tukang.orders.show', [
            'order' => $order,
        ]);
    }

    // PUT /tukang/orders/{order}/accept
    public function accept(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->tukang_id === $request->user()->id, 404, 'Order tidak ditemukan.');

        if ($order->status !== 'pending') {
            return back()->with('error', 'Order hanya bisa diterima jika masih berstatus pending.');
        }

        $order->update(['status' => 'accepted']);

        return redirect()->route('tukang.orders.show', $order->id)
            ->with('success', 'Order berhasil diterima.');
    }

    // PUT /tukang/orders/{order}/reject
    public function reject(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->tukang_id === $request->user()->id, 404, 'Order tidak ditemukan.');

        if ($order->status !== 'pending') {
            return back()->with('error', 'Order hanya bisa ditolak jika masih berstatus pending.');
        }

        $request->validate(['cancel_reason' => 'required|string|max:255']);

        $order->update([
            'status'        => 'cancelled',
            'cancel_reason' => $request->cancel_reason,
        ]);

        return redirect()->route('tukang.orders.index')
            ->with('success', 'Order ditolak.');
    }

    // PUT /tukang/orders/{order}/start
    public function start(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->tukang_id === $request->user()->id, 404, 'Order tidak ditemukan.');

        if ($order->status !== 'accepted') {
            return back()->with('error', 'Order harus berstatus accepted sebelum bisa dimulai.');
        }

        $order->update([
            'status'     => 'on_progress',
            'started_at' => now(),
        ]);

        return redirect()->route('tukang.orders.show', $order->id)
            ->with('success', 'Pengerjaan dimulai.');
    }

    // PUT /tukang/orders/{order}/complete
    public function complete(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->tukang_id === $request->user()->id, 404, 'Order tidak ditemukan.');

        if ($order->status !== 'on_progress') {
            return back()->with('error', 'Order harus berstatus on_progress untuk diselesaikan. Status saat ini: ' . $order->status);
        }

        DB::beginTransaction();
        try {
            $order->update([
                'status'       => 'completed',
                'completed_at' => now(),
            ]);

            $earning = PartnerEarning::where('order_id', $order->id)->first();

            if ($earning && $earning->status === 'pending') {
                $earning->update([
                    'status'     => 'settled',
                    'settled_at' => now(),
                ]);
            } elseif (!$earning) {
                $platformFeeRate = 0.10;
                $orderAmount     = (float) $order->total_price;
                $platformFee     = round($orderAmount * $platformFeeRate, 2);
                $tukangAmount    = round($orderAmount - $platformFee, 2);

                $earning = PartnerEarning::create([
                    'tukang_id'    => $order->tukang_id,
                    'order_id'     => $order->id,
                    'order_amount' => $orderAmount,
                    'platform_fee' => $platformFee,
                    'amount'       => $tukangAmount,
                    'status'       => 'settled',
                    'settled_at'   => now(),
                ]);
            }

            UserNotification::send(
                userId: $order->customer_id,
                title: 'Pekerjaan Selesai',
                body: 'Tukang telah menyelesaikan pekerjaan. Silakan berikan ulasan.',
                type: 'order_completed',
                notifiable: $order,
                data: [
                    'order_id'     => $order->id,
                    'order_number' => $order->order_number,
                ],
            );

            DB::commit();

            return redirect()->route('tukang.orders.show', $order->id)
                ->with('success', 'Order berhasil diselesaikan.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('[complete] Error: ' . $e->getMessage(), ['order_id' => $order->id]);

            return back()->with('error', 'Gagal menyelesaikan order: ' . $e->getMessage());
        }
    }

    // GET /tukang/orders/{order}/progress/create
    public function createProgress(Request $request, Order $order): View
    {
        abort_unless($order->tukang_id === $request->user()->id, 404, 'Order tidak ditemukan.');

        return view('tukang.orders.progress-create', [
            'order' => $order,
        ]);
    }

    // POST /tukang/orders/{order}/progress
    public function addProgress(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->tukang_id === $request->user()->id, 404, 'Order tidak ditemukan.');

        if ($order->status !== 'on_progress') {
            return back()->with('error', 'Progress hanya bisa ditambahkan saat order sedang dikerjakan.');
        }

        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'percent'     => 'required|integer|min:0|max:100',
            'photos'      => 'nullable|array|max:5',
            'photos.*'    => 'image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);

        DB::beginTransaction();
        try {
            $progress = OrderProgress::create([
                'order_id'    => $order->id,
                'title'       => $request->title,
                'description' => $request->description,
                'percent'     => $request->percent,
                'reported_at' => now(),
            ]);

            if ($request->hasFile('photos')) {
                foreach ($request->file('photos') as $foto) {
                    $path = $this->uploadImage($foto, 'orders');
                    $url  = asset($path);

                    OrderProgressPhoto::create([
                        'order_progress_id' => $progress->id,
                        'photo_path'        => $path,
                        'photo_url'         => $url,
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('tukang.orders.show', $order->id)
                ->with('success', 'Progress berhasil ditambahkan.');
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('[addProgress] Error: ' . $e->getMessage(), ['order_id' => $order->id]);

            return back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // DELETE /tukang/orders/{order}/progress/{progress}
    public function deleteProgress(Request $request, Order $order, OrderProgress $progress): RedirectResponse
    {
        abort_unless($order->tukang_id === $request->user()->id, 404, 'Order tidak ditemukan.');
        abort_unless($progress->order_id === $order->id, 404, 'Progress tidak ditemukan.');

        foreach ($progress->photos as $photo) {
            $this->deleteImage($photo->photo_path);
        }

        $progress->delete();

        return redirect()->route('tukang.orders.show', $order->id)
            ->with('success', 'Progress berhasil dihapus.');
    }

    private function getStatusSummary(int $tukangId): array
    {
        $counts = Order::where('tukang_id', $tukangId)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        return [
            'pending'     => $counts['pending']     ?? 0,
            'accepted'    => $counts['accepted']    ?? 0,
            'on_progress' => $counts['on_progress'] ?? 0,
            'completed'   => $counts['completed']   ?? 0,
            'cancelled'   => $counts['cancelled']   ?? 0,
        ];
    }
}

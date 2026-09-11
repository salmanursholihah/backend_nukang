<?php

namespace App\Http\Controllers\Web\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Review;
use App\Models\ReviewMedia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ReviewController extends Controller
{
    // GET /customer/reviews
    public function index(Request $request): View
    {
        $reviews = Review::with([
            'tukang:id,name,avatar',
            'tukang.tukangProfile:user_id,photo',
            'order:id,order_number',
        ])
            ->where('customer_id', $request->user()->id)
            ->latest()
            ->paginate($request->get('per_page', 10))
            ->withQueryString();

        return view('customer.reviews.index', [
            'reviews' => $reviews,
        ]);
    }

    // GET /customer/orders/{order}/review/create
    public function create(Request $request, Order $order): View
    {
        abort_unless($order->customer_id === $request->user()->id, 404, 'Order tidak ditemukan.');
        abort_unless($order->status === 'completed', 422, 'Order belum selesai.');

        return view('customer.reviews.create', [
            'order' => $order,
        ]);
    }

    // POST /customer/reviews
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'order_id' => 'required|integer|exists:orders,id',
            'rating'   => 'required|integer|min:1|max:5',
            'comment'  => 'nullable|string|max:500',
            'tags'     => 'nullable|array',
            'tags.*'   => 'string|max:100',
            'media'    => 'nullable|array|max:5',
            'media.*'  => 'file|mimes:jpg,jpeg,png,webp,mp4,mov,avi,mkv|max:51200',
        ]);

        $customerId = $request->user()->id;

        $order = Order::where('id', $request->order_id)
            ->where('customer_id', $customerId)
            ->where('status', 'completed')
            ->firstOrFail();

        if (Review::where('order_id', $order->id)->exists()) {
            return back()->with('error', 'Kamu sudah memberikan review untuk order ini.');
        }

        $review = Review::create([
            'order_id'    => $order->id,
            'customer_id' => $customerId,
            'tukang_id'   => $order->tukang_id,
            'rating'      => $request->rating,
            'comment'     => $request->comment,
            'tags'        => $request->tags ?? [],
        ]);

        $mediaFiles = $request->file('media') ?? [];

        Log::info('[Web ReviewController] media count: ' . count($mediaFiles));

        foreach ($mediaFiles as $file) {
            if (! $file->isValid()) continue;

            $mime = $file->getMimeType() ?? '';
            $type = str_starts_with($mime, 'video/') ? 'video' : 'image';

            $path = $file->store('review_media', 'public');
            $url  = Storage::url($path);

            ReviewMedia::create([
                'review_id' => $review->id,
                'file_path' => $path,
                'file_url'  => $url,
                'type'      => $type,
            ]);
        }

        return redirect()->route('customer.reviews.index')
            ->with('success', 'Review berhasil dikirim!');
    }
}

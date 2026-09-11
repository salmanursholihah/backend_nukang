<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ReviewController extends Controller
{
    // GET /admin/reviews
    public function index(Request $request): View
    {
        $query = Review::with([
            'customer:id,name',
            'tukang:id,name',
            'order:id,order_number',
        ]);

        if ($request->filled('tukang_id')) {
            $query->where('tukang_id', $request->tukang_id);
        }

        if ($request->filled('rating')) {
            $query->where('rating', $request->rating);
        }

        if ($request->filled('is_published')) {
            $query->where('is_published', (bool) $request->is_published);
        }

        $reviews = $query->latest()->paginate($request->get('per_page', 15))->withQueryString();

        return view('admin.reviews.index', [
            'reviews' => $reviews,
            'filters' => $request->only(['tukang_id', 'rating', 'is_published']),
        ]);
    }

    // GET /admin/reviews/{review}
    public function show(Review $review): View
    {
        $review->load([
            'customer:id,name,avatar',
            'tukang:id,name',
            'order:id,order_number,service_date',
        ]);

        return view('admin.reviews.show', [
            'review' => $review,
        ]);
    }

    // DELETE /admin/reviews/{review}
    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return redirect()->route('admin.reviews.index')
            ->with('success', 'Review berhasil dihapus.');
    }

    // PUT /admin/reviews/{review}/unpublish
    public function unpublish(Review $review): RedirectResponse
    {
        $review->update(['is_published' => ! $review->is_published]);

        $status = $review->is_published ? 'dipublish' : 'disembunyikan';

        return back()->with('success', "Review berhasil {$status}.");
    }
}

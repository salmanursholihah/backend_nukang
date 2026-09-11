<?php

namespace App\Http\Controllers\Web\Public;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\TukangLocation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TukangController extends Controller
{
    // GET /tukangs
    public function index(Request $request): View
    {
        $request->validate([
            'lat'         => 'required|numeric',
            'lng'         => 'required|numeric',
            'radius'      => 'sometimes|numeric|min:1|max:100',
            'service_id'  => 'sometimes|exists:services,id',
            'category_id' => 'sometimes|exists:categories,id',
            'min_rating'  => 'sometimes|numeric|min:1|max:5',
            'sort'        => 'sometimes|in:distance,rating,jobs',
            'per_page'    => 'sometimes|integer|min:1|max:50',
        ]);

        $lat    = $request->lat;
        $lng    = $request->lng;
        $radius = $request->get('radius', 10);
        $sort   = $request->get('sort', 'distance');

        $query = TukangLocation::query()
            ->selectRaw("
                tukang_locations.tukang_id,
                tukang_locations.is_online,
                users.name,
                tukang_profiles.photo,
                tukang_profiles.city,
                tukang_profiles.rating,
                tukang_profiles.total_jobs,
                tukang_profiles.total_reviews,
                tukang_profiles.is_verified,
                tukang_profiles.radius_km,
                (
                    6371 * acos(
                        cos(radians(?)) *
                        cos(radians(tukang_locations.latitude)) *
                        cos(radians(tukang_locations.longitude) - radians(?)) +
                        sin(radians(?)) *
                        sin(radians(tukang_locations.latitude))
                    )
                ) as distance_km
            ", [$lat, $lng, $lat])
            ->join('users', 'users.id', '=', 'tukang_locations.tukang_id')
            ->join('tukang_profiles', 'tukang_profiles.user_id', '=', 'tukang_locations.tukang_id')
            ->where('users.is_active', true)
            ->where('tukang_profiles.is_available', true)
            ->where('tukang_locations.is_online', true)
            ->having('distance_km', '<=', $radius)
            ->orderBy('distance_km');

        if ($request->filled('service_id')) {
            $query->join('tukang_services', 'tukang_services.tukang_id', '=', 'tukang_locations.tukang_id')
                ->where('tukang_services.service_id', $request->service_id);
        }

        if ($request->filled('category_id')) {
            $query->whereIn('tukang_locations.tukang_id', function ($sub) use ($request) {
                $sub->select('tukang_services.tukang_id')
                    ->from('tukang_services')
                    ->join('services', 'services.id', '=', 'tukang_services.service_id')
                    ->where('services.category_id', $request->category_id);
            });
        }

        if ($request->filled('min_rating')) {
            $query->where('tukang_profiles.rating', '>=', $request->min_rating);
        }

        $query->distinct();

        match ($sort) {
            'rating' => $query->orderByDesc('tukang_profiles.rating'),
            'jobs'   => $query->orderByDesc('tukang_profiles.total_jobs'),
            default  => $query->orderBy('distance_km'),
        };

        $perPage = $request->get('per_page', 10);
        $tukangs = $query->paginate($perPage)->withQueryString();

        return view('public.tukangs.index', [
            'tukangs' => $tukangs,
            'meta'    => [
                'radius_km' => $radius,
                'lat'       => $lat,
                'lng'       => $lng,
            ],
        ]);
    }

    // GET /tukangs/{tukang}
    public function show(Request $request, User $tukang): View
    {
        abort_unless($tukang->isTukang(), 404, 'Tukang tidak ditemukan.');
        abort_unless($tukang->is_active, 404, 'Tukang tidak tersedia.');

        $tukang->load(['tukangProfile', 'tukangLocation', 'tukangServices.category']);

        $profile  = $tukang->tukangProfile;
        $location = $tukang->tukangLocation;

        $distanceKm = null;
        if ($request->filled('lat') && $request->filled('lng') && $location) {
            $distanceKm = $this->calculateDistance($request->lat, $request->lng, $location->latitude, $location->longitude);
        }

        $latestReviews = Review::with('customer:id,name,avatar')
            ->where('tukang_id', $tukang->id)
            ->where('is_published', true)
            ->latest()
            ->limit(5)
            ->get();

        return view('public.tukangs.show', [
            'tukang'         => $tukang,
            'profile'        => $profile,
            'location'       => $location,
            'distanceKm'     => $distanceKm ? round($distanceKm, 2) : null,
            'latestReviews'  => $latestReviews,
        ]);
    }

    // GET /tukangs/{tukang}/reviews
    public function reviews(Request $request, User $tukang): View
    {
        abort_unless($tukang->isTukang(), 404, 'Tukang tidak ditemukan.');

        $query = Review::with('customer:id,name,avatar')
            ->where('tukang_id', $tukang->id)
            ->where('is_published', true);

        if ($request->filled('rating')) {
            $query->where('rating', $request->rating);
        }

        $reviews = $query->latest()->paginate($request->get('per_page', 10))->withQueryString();

        return view('public.tukangs.reviews', [
            'tukang'        => $tukang,
            'reviews'       => $reviews,
            'ratingSummary' => $this->getRatingSummary($tukang->id),
        ]);
    }

    // GET /tukangs/{tukang}/services
    public function services(User $tukang): View
    {
        abort_unless($tukang->isTukang(), 404, 'Tukang tidak ditemukan.');

        $tukang->load('tukangServices.category');

        return view('public.tukangs.services', [
            'tukang' => $tukang,
        ]);
    }

    private function getRatingSummary(int $tukangId): array
    {
        $reviews = Review::where('tukang_id', $tukangId)
            ->where('is_published', true)
            ->selectRaw('rating, count(*) as total')
            ->groupBy('rating')
            ->pluck('total', 'rating')
            ->toArray();

        $summary = [];
        for ($i = 5; $i >= 1; $i--) {
            $summary[$i] = $reviews[$i] ?? 0;
        }

        return $summary;
    }

    private function calculateDistance(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadius = 6371;

        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2))
            * sin($dLng / 2) * sin($dLng / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}
<?php

namespace App\Http\Controllers\Web\Public;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\TukangLocation;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    // GET /services
    public function index(Request $request): View
    {
        $query = Service::with('category')->where('is_active', true);

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $services = $query->orderBy('name')->get();

        $nearbyCount = [];
        if ($request->filled('lat') && $request->filled('lng')) {
            $nearbyCount = $this->countNearbyTukangs($request->lat, $request->lng, $services->pluck('id')->toArray());
        }

        return view('public.services.index', [
            'services'    => $services,
            'nearbyCount' => $nearbyCount,
            'filters'     => $request->only(['category_id', 'search', 'lat', 'lng']),
        ]);
    }

    // GET /services/{service}
    public function show(Request $request, Service $service): View
    {
        abort_unless($service->is_active, 404, 'Service tidak ditemukan.');

        $service->load('category');

        $nearbyTukangs = [];
        if ($request->filled('lat') && $request->filled('lng')) {
            $radius        = $request->get('radius', 10);
            $nearbyTukangs = $this->getNearbyTukangs($service->id, $request->lat, $request->lng, $radius);
        }

        return view('public.services.show', [
            'service'       => $service,
            'nearbyTukangs' => $nearbyTukangs,
        ]);
    }

    // Aman pakai scope nearby() — tidak join ke tabel yang punya kolom is_online lain (users/tukang_profiles)
    private function countNearbyTukangs(float $lat, float $lng, array $serviceIds): array
    {
        $result = [];

        foreach ($serviceIds as $serviceId) {
            $count = TukangLocation::nearby($lat, $lng, 10)
                ->join('tukang_services', 'tukang_services.tukang_id', '=', 'tukang_locations.tukang_id')
                ->where('tukang_services.service_id', $serviceId)
                ->count();

            $result[$serviceId] = $count;
        }

        return $result;
    }

    // Tidak memakai scope nearby() di sini — method ini join ke `users` (yang juga punya
    // kolom is_online), sedangkan scope nearby() menulis where('is_online', ...) tanpa
    // prefix tabel sehingga jadi ambigu begitu di-join. Query dibangun manual di sini
    // dengan kolom yang sudah di-qualify, tanpa mengubah model (dipakai juga oleh API).
    private function getNearbyTukangs(int $serviceId, float $lat, float $lng, float $radius): array
    {
        return TukangLocation::query()
            ->join('tukang_services', 'tukang_services.tukang_id', '=', 'tukang_locations.tukang_id')
            ->join('users', 'users.id', '=', 'tukang_locations.tukang_id')
            ->join('tukang_profiles', 'tukang_profiles.user_id', '=', 'tukang_locations.tukang_id')
            ->where('tukang_locations.is_online', true)
            ->where('tukang_services.service_id', $serviceId)
            ->where('tukang_profiles.is_available', true)
            ->where('tukang_profiles.is_verified', true)
            ->select([
                'tukang_locations.tukang_id',
                'users.name',
                'tukang_profiles.photo',
                'tukang_profiles.rating',
                'tukang_profiles.total_jobs',
                'tukang_services.custom_price',
            ])
            ->selectRaw('
                ( 6371 * acos(
                    cos(radians(?)) * cos(radians(tukang_locations.latitude))
                    * cos(radians(tukang_locations.longitude) - radians(?))
                    + sin(radians(?)) * sin(radians(tukang_locations.latitude))
                )) AS distance_km
            ', [$lat, $lng, $lat])
            ->having('distance_km', '<=', $radius)
            ->orderBy('distance_km')
            ->limit(10)
            ->get()
            ->map(fn($t) => [
                'tukang_id'    => $t->tukang_id,
                'name'         => $t->name,
                'photo_url'    => $t->photo ? asset($t->photo) : null,
                'rating'       => $t->rating,
                'total_jobs'   => $t->total_jobs,
                'custom_price' => $t->custom_price,
                'distance_km'  => round($t->distance_km, 2),
            ])
            ->toArray();
    }
}
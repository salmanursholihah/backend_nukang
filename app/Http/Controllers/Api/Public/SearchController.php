<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    // =========================================================
    // GET /api/search?q=listrik&per_page=10&page=1
    //
    // Mengembalikan tukang dan layanan yang cocok dengan kata kunci.
    // Semua kondisi memakai parameter binding (tidak ada string SQL
    // yang disusun dari input). Karakter wildcard LIKE (% _ \) pada
    // input di-escape supaya dicari apa adanya.
    // =========================================================
    public function index(Request $request): JsonResponse
    {
        $data = $request->validate([
            'q'        => 'required|string|min:2|max:60',
            'per_page' => 'sometimes|integer|min:1|max:20',
            'page'     => 'sometimes|integer|min:1',
        ]);

        $perPage = (int) ($data['per_page'] ?? 10);
        $like    = '%' . $this->escapeLike(trim($data['q'])) . '%';

        // ── Layanan ────────────────────────────────────────
        $services = Service::query()
            ->with('category:id,name')
            ->where('is_active', true)
            ->where(function ($q) use ($like) {
                $q->where('name', 'like', $like)
                  ->orWhere('description', 'like', $like)
                  ->orWhereHas('category', fn ($c) => $c->where('name', 'like', $like));
            })
            ->orderBy('name')
            ->paginate($perPage);

        // ── Tukang ─────────────────────────────────────────
        $tukangs = User::query()
            ->join('tukang_profiles', 'tukang_profiles.user_id', '=', 'users.id')
            ->where('users.role', 'tukang')
            ->where('users.is_active', true)
            ->where(function ($q) use ($like) {
                $q->where('users.name', 'like', $like)
                  ->orWhere('tukang_profiles.city', 'like', $like)
                  ->orWhere('tukang_profiles.bio', 'like', $like)
                  ->orWhereExists(function ($sub) use ($like) {
                      $sub->selectRaw('1')
                          ->from('tukang_services')
                          ->join('services', 'services.id', '=', 'tukang_services.service_id')
                          ->whereColumn('tukang_services.tukang_id', 'users.id')
                          ->where('services.is_active', true)
                          ->where('services.name', 'like', $like);
                  });
            })
            ->orderByDesc('tukang_profiles.is_verified')
            ->orderByDesc('tukang_profiles.rating')
            ->orderBy('users.name')
            ->select([
                'users.id',
                'users.name',
                'tukang_profiles.photo',
                'tukang_profiles.city',
                'tukang_profiles.rating',
                'tukang_profiles.total_jobs',
                'tukang_profiles.total_reviews',
                'tukang_profiles.is_verified',
            ])
            ->paginate($perPage);

        return response()->json([
            'status'  => true,
            'message' => 'OK',
            'data'    => [
                'tukangs'  => $tukangs->getCollection()->map(fn ($t) => [
                    'id'            => $t->id,
                    'name'          => $t->name,
                    'photo_url'     => $t->photo ? asset($t->photo) : null,
                    'city'          => $t->city,
                    'rating'        => (float) $t->rating,
                    'total_jobs'    => (int) $t->total_jobs,
                    'total_reviews' => (int) $t->total_reviews,
                    'is_verified'   => (bool) $t->is_verified,
                ])->values(),
                'services' => $services->getCollection()->map(fn ($s) => [
                    'id'            => $s->id,
                    'name'          => $s->name,
                    'category_id'   => $s->category_id,
                    'category_name' => $s->category?->name,
                    'thumbnail_url' => $s->thumbnail ? asset($s->thumbnail) : null,
                    'base_price'    => $s->base_price !== null ? (float) $s->base_price : null,
                    'unit'          => $s->unit,
                ])->values(),
            ],
            'meta' => [
                'tukangs'  => $this->meta($tukangs),
                'services' => $this->meta($services),
            ],
        ]);
    }

    private function meta($p): array
    {
        return [
            'current_page' => $p->currentPage(),
            'last_page'    => $p->lastPage(),
            'per_page'     => $p->perPage(),
            'total'        => $p->total(),
        ];
    }

    private function escapeLike(string $value): string
    {
        return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $value);
    }
}

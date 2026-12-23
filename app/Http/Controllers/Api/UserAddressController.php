<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\UserAddress;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserAddressController extends Controller
{
    /** Semua query dibatasi ke user yang login: user hanya bisa menyentuh miliknya. */
    private function mine(Request $request)
    {
        return UserAddress::where('user_id', $request->user()->id);
    }

    public function index(Request $request): JsonResponse
    {
        $items = $this->mine($request)
            ->orderByDesc('is_default')
            ->orderBy('id')
            ->get();

        return response()->json(['status' => true, 'message' => 'OK', 'data' => $items]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'label'      => 'required|string|max:50',
            'address'    => 'required|string|max:500',
            'latitude'   => 'nullable|numeric|between:-90,90',
            'longitude'  => 'nullable|numeric|between:-180,180',
            'is_default' => 'sometimes|boolean',
        ]);

        $address = DB::transaction(function () use ($request, $data) {
            $first = !$this->mine($request)->exists();
            $makeDefault = $first || ($data['is_default'] ?? false);

            if ($makeDefault) {
                $this->mine($request)->update(['is_default' => false]);
            }

            return UserAddress::create([
                ...$data,
                'user_id'    => $request->user()->id,
                'is_default' => $makeDefault,
            ]);
        });

        return response()->json(['status' => true, 'message' => 'Alamat disimpan', 'data' => $address], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $address = $this->mine($request)->findOrFail($id);

        $data = $request->validate([
            'label'     => 'sometimes|required|string|max:50',
            'address'   => 'sometimes|required|string|max:500',
            'latitude'  => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);

        $address->update($data);

        return response()->json(['status' => true, 'message' => 'OK', 'data' => $address->fresh()]);
    }

    public function setDefault(Request $request, int $id): JsonResponse
    {
        $address = $this->mine($request)->findOrFail($id);

        DB::transaction(function () use ($request, $address) {
            $this->mine($request)->update(['is_default' => false]);
            $address->update(['is_default' => true]);
        });

        return response()->json(['status' => true, 'message' => 'OK', 'data' => $address->fresh()]);
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $address = $this->mine($request)->findOrFail($id);
        $wasDefault = $address->is_default;
        $address->delete();

        // Kalau yang dihapus alamat utama, jadikan alamat tertua sebagai utama.
        if ($wasDefault) {
            $next = $this->mine($request)->orderBy('id')->first();
            $next?->update(['is_default' => true]);
        }

        return response()->json(['status' => true, 'message' => 'Alamat dihapus']);
    }
}

<?php

namespace App\Http\Controllers\Web\Tukang;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Traits\ImageUploadTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class TukangProfileController extends Controller
{
    use ImageUploadTrait;

    // GET /tukang/profile
    public function show(Request $request): View
    {
        $user = $request->user();
        $user->load(['tukangProfile', 'tukangLocation', 'tukangServices.category']);

        return view('tukang.profile.show', [
            'user' => $user,
        ]);
    }

    // GET /tukang/profile/edit
    public function edit(Request $request): View
    {
        $user = $request->user();
        $user->load(['tukangProfile']);

        return view('tukang.profile.edit', [
            'user' => $user,
        ]);
    }

    // PUT /tukang/profile
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $request->validate([
            'name'      => 'sometimes|string|max:255',
            'phone'     => 'sometimes|string|max:20|unique:users,phone,' . $user->id,
            'address'   => 'sometimes|string',
            'city'      => 'sometimes|string|max:100',
            'province'  => 'sometimes|string|max:100',
            'bio'       => 'sometimes|string|max:500',
            'radius_km' => 'sometimes|numeric|min:1|max:100',
            'latitude'  => 'sometimes|numeric',
            'longitude' => 'sometimes|numeric',
        ]);

        if ($request->hasAny(['name', 'phone'])) {
            $user->update($request->only('name', 'phone'));
        }

        $profileData = $request->only('address', 'city', 'province', 'bio', 'radius_km', 'latitude', 'longitude');
        if (! empty($profileData)) {
            $user->tukangProfile()->updateOrCreate(['user_id' => $user->id], $profileData);
        }

        return redirect()->route('tukang.profile.show')
            ->with('success', 'Profil berhasil diupdate.');
    }

    // POST /tukang/profile/photo
    public function updatePhoto(Request $request): RedirectResponse
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $user    = $request->user();
        $profile = $user->tukangProfile;

        abort_unless($profile, 404, 'Profil tukang tidak ditemukan.');

        $path = $this->replaceImage($request->file('photo'), 'tukang', $profile->photo);
        $profile->update(['photo' => $path]);

        return back()->with('success', 'Foto profil berhasil diupdate.');
    }

    // POST /tukang/profile/id-card
    public function uploadIdCard(Request $request): RedirectResponse
    {
        $request->validate([
            'id_card' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $user    = $request->user();
        $profile = $user->tukangProfile;

        abort_unless($profile, 404, 'Profil tukang tidak ditemukan.');

        $path = $this->replaceImage($request->file('id_card'), 'tukang', $profile->id_card_photo);
        $profile->update([
            'id_card_photo' => $path,
            'is_verified'   => false,
        ]);

        return back()->with('success', 'KTP berhasil diupload. Menunggu verifikasi admin.');
    }

    // GET /tukang/services
    public function services(Request $request): View
    {
        $user = $request->user();
        $user->load('tukangServices.category');

        return view('tukang.profile.services', [
            'user' => $user,
        ]);
    }

    // GET /tukang/services/create
    public function createService(): View
    {
        return view('tukang.profile.services-create', [
            'services' => Service::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    // POST /tukang/services
    public function addService(Request $request): RedirectResponse
    {
        $request->validate([
            'service_id'   => 'required|exists:services,id',
            'custom_price' => 'nullable|numeric|min:0',
            'notes'        => 'nullable|string|max:255',
        ]);

        $user = $request->user();

        $exists = DB::table('tukang_services')
            ->where('tukang_id', $user->id)
            ->where('service_id', $request->service_id)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Service ini sudah ada di daftar keahlian kamu.');
        }

        DB::table('tukang_services')->insert([
            'tukang_id'    => $user->id,
            'service_id'   => $request->service_id,
            'custom_price' => $request->input('custom_price'),
            'notes'        => $request->input('notes'),
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        return redirect()->route('tukang.profile.services')
            ->with('success', 'Service berhasil ditambahkan ke keahlian kamu.');
    }

    // DELETE /tukang/services/{service}
    public function removeService(Request $request, Service $service): RedirectResponse
    {
        $user = $request->user();

        $deleted = DB::table('tukang_services')
            ->where('tukang_id', $user->id)
            ->where('service_id', $service->id)
            ->delete();

        if (! $deleted) {
            return back()->with('error', 'Service tidak ditemukan di daftar keahlian kamu.');
        }

        return back()->with('success', 'Service berhasil dihapus dari keahlian kamu.');
    }
}

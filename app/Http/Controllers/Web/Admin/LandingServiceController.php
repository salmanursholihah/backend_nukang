<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\LandingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LandingServiceController extends Controller
{
    public function index()
    {
        $services = LandingService::orderBy('order')->get();

        return view('admin.landing.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.landing.services.form', ['service' => new LandingService()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('landing/services', 'public');
        }
        if ($request->hasFile('avatar')) {
            $data['provider_avatar_image'] = $request->file('avatar')->store('landing/avatars', 'public');
        }

        LandingService::create($data);

        return redirect()->route('admin.services.index')->with('success', 'Layanan ditambahkan.');
    }

    public function edit(LandingService $service)
    {
        return view('admin.landing.services.form', compact('service'));
    }

    public function update(Request $request, LandingService $service)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            if ($service->image_path) {
                Storage::disk('public')->delete($service->image_path);
            }
            $data['image_path'] = $request->file('image')->store('landing/services', 'public');
        }
        if ($request->hasFile('avatar')) {
            if ($service->provider_avatar_image) {
                Storage::disk('public')->delete($service->provider_avatar_image);
            }
            $data['provider_avatar_image'] = $request->file('avatar')->store('landing/avatars', 'public');
        }

        $service->update($data);

        return redirect()->route('admin.services.index')->with('success', 'Layanan diperbarui.');
    }

    public function destroy(LandingService $service)
    {
        if ($service->image_path) {
            Storage::disk('public')->delete($service->image_path);
        }
        if ($service->provider_avatar_image) {
            Storage::disk('public')->delete($service->provider_avatar_image);
        }
        $service->delete();

        return back()->with('success', 'Layanan dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'category_name' => 'required|string|max:100',
            'title' => 'required|string|max:150',
            'provider_name' => 'required|string|max:100',
            'provider_avatar_initial' => 'nullable|string|max:2',
            'rating' => 'required|numeric|min:0|max:5',
            'price_label' => 'nullable|string|max:50',
            'price' => 'required|string|max:100',
            'image_gradient_class' => 'nullable|string|max:50',
            'link' => 'nullable|string|max:255',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
            'image' => 'nullable|image|max:2048',
            'avatar' => 'nullable|image|max:1024',
        ]);

        $data['price_label'] = $data['price_label'] ?? 'Mulai';
        $data['link'] = $data['link'] ?? '#';
        $data['order'] = $data['order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active', true);

        unset($data['image'], $data['avatar']);

        return $data;
    }
}
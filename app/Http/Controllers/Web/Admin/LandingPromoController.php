<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\LandingPromo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LandingPromoController extends Controller
{
    public function index()
    {
        $promos = LandingPromo::orderBy('order')->get();

        return view('admin.landing.promos.index', compact('promos'));
    }

    public function create()
    {
        return view('admin.landing.promos.form', ['promo' => new LandingPromo()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('background_image')) {
            $data['background_image'] = $request->file('background_image')->store('landing/promos', 'public');
        }

        LandingPromo::create($data);

        return redirect()->route('admin.promos.index')->with('success', 'Promo ditambahkan.');
    }

    public function edit(LandingPromo $promo)
    {
        return view('admin.landing.promos.form', compact('promo'));
    }

    public function update(Request $request, LandingPromo $promo)
    {
        $data = $this->validated($request);

        if ($request->hasFile('background_image')) {
            if ($promo->background_image) {
                Storage::disk('public')->delete($promo->background_image);
            }
            $data['background_image'] = $request->file('background_image')->store('landing/promos', 'public');
        }

        $promo->update($data);

        return redirect()->route('admin.promos.index')->with('success', 'Promo diperbarui.');
    }

    public function destroy(LandingPromo $promo)
    {
        if ($promo->background_image) {
            Storage::disk('public')->delete($promo->background_image);
        }
        $promo->delete();

        return back()->with('success', 'Promo dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:150',
            'description' => 'nullable|string|max:255',
            'button_text' => 'nullable|string|max:50',
            'button_link' => 'nullable|string|max:255',
            'text_theme' => 'required|in:dark,light',
            'button_theme' => 'required|in:dark,primary',
            'background_class' => 'nullable|string|max:50',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
            'background_image' => 'nullable|image|max:3072',
        ]);

        $data['button_text'] = $data['button_text'] ?? 'Klaim Promo';
        $data['button_link'] = $data['button_link'] ?? '#';
        $data['order'] = $data['order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active', true);

        unset($data['background_image']);

        return $data;
    }
}
<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\LandingFeature;
use Illuminate\Http\Request;

class LandingFeatureController extends Controller
{
    public function index()
    {
        $features = LandingFeature::orderBy('order')->get();

        return view('admin.landing.features.index', compact('features'));
    }

    public function create()
    {
        return view('admin.landing.features.form', ['feature' => new LandingFeature()]);
    }

    public function store(Request $request)
    {
        LandingFeature::create($this->validated($request));

        return redirect()->route('admin.features.index')->with('success', 'Fitur ditambahkan.');
    }

    public function edit(LandingFeature $feature)
    {
        return view('admin.landing.features.form', compact('feature'));
    }

    public function update(Request $request, LandingFeature $feature)
    {
        $feature->update($this->validated($request));

        return redirect()->route('admin.features.index')->with('success', 'Fitur diperbarui.');
    }

    public function destroy(LandingFeature $feature)
    {
        $feature->delete();

        return back()->with('success', 'Fitur dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'icon_svg' => 'nullable|string',
            'title' => 'required|string|max:100',
            'description' => 'required|string|max:255',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $data['order'] = $data['order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active', true);

        return $data;
    }
}
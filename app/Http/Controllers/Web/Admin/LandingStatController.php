<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\LandingStat;
use Illuminate\Http\Request;

class LandingStatController extends Controller
{
    public function index()
    {
        $stats = LandingStat::orderBy('order')->get();

        return view('admin.landing.stats.index', compact('stats'));
    }

    public function create()
    {
        return view('admin.landing.stats.form', ['stat' => new LandingStat()]);
    }

    public function store(Request $request)
    {
        LandingStat::create($this->validated($request));

        return redirect()->route('admin.stats.index')->with('success', 'Statistik ditambahkan.');
    }

    public function edit(LandingStat $stat)
    {
        return view('admin.landing.stats.form', compact('stat'));
    }

    public function update(Request $request, LandingStat $stat)
    {
        $stat->update($this->validated($request));

        return redirect()->route('admin.stats.index')->with('success', 'Statistik diperbarui.');
    }

    public function destroy(LandingStat $stat)
    {
        $stat->delete();

        return back()->with('success', 'Statistik dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'label' => 'required|string|max:100',
            'target_value' => 'required|numeric|min:0',
            'is_decimal' => 'nullable|boolean',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $data['order'] = $data['order'] ?? 0;
        $data['is_decimal'] = $request->boolean('is_decimal');
        $data['is_active'] = $request->boolean('is_active', true);

        return $data;
    }
}
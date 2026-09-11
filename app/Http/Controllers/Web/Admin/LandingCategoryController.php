<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\LandingCategory;
use Illuminate\Http\Request;

class LandingCategoryController extends Controller
{
    public function index()
    {
        $categories = LandingCategory::orderBy('order')->get();

        return view('admin.landing.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.landing.categories.form', ['category' => new LandingCategory()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        LandingCategory::create($data);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori ditambahkan.');
    }

    public function edit(LandingCategory $category)
    {
        return view('admin.landing.categories.form', compact('category'));
    }

    public function update(Request $request, LandingCategory $category)
    {
        $data = $this->validated($request);
        $category->update($data);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori diperbarui.');
    }

    public function destroy(LandingCategory $category)
    {
        $category->delete();

        return back()->with('success', 'Kategori dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'icon_svg' => 'nullable|string',
            'link' => 'nullable|string|max:255',
            'is_all' => 'nullable|boolean',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $data['link'] = $data['link'] ?? '#';
        $data['order'] = $data['order'] ?? 0;
        $data['is_all'] = $request->boolean('is_all');
        $data['is_active'] = $request->boolean('is_active', true);

        return $data;
    }
}
<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Traits\ImageUploadTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class CategoryController extends Controller
{
    use ImageUploadTrait;

    // GET /admin/categories
    public function index(Request $request): View
    {
        $query = Category::withCount('services');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', (bool) $request->is_active);
        }

        $categories = $query->latest()->paginate($request->get('per_page', 15))->withQueryString();

        return view('admin.categories.index', [
            'categories' => $categories,
            'filters'    => $request->only(['search', 'is_active']),
        ]);
    }

    // GET /admin/categories/create
    public function create(): View
    {
        return view('admin.categories.create');
    }

    // GET /admin/categories/{category}
    public function show(Category $category): View
    {
        $category->load(['services' => fn($q) => $q->orderBy('name')]);

        return view('admin.categories.show', [
            'category' => $category,
        ]);
    }

    // GET /admin/categories/{category}/edit
    public function edit(Category $category): View
    {
        return view('admin.categories.edit', [
            'category' => $category,
        ]);
    }

    // POST /admin/categories
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'      => 'required|string|max:100|unique:categories,name',
            'image'     => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:1024',
            'is_active' => 'sometimes|boolean',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $this->uploadImage($request->file('image'), 'categories');
        }

        $category = Category::create([
            'name'      => $request->name,
            'slug'      => Str::slug($request->name),
            'image'     => $imagePath,
            'is_active' => $request->input('is_active', true),
        ]);

        return redirect()->route('admin.categories.show', $category->id)
            ->with('success', 'Kategori berhasil dibuat.');
    }

    // PUT /admin/categories/{category}
    public function update(Request $request, Category $category): RedirectResponse
    {
        $request->validate([
            'name'      => 'sometimes|string|max:100|unique:categories,name,' . $category->id,
            'image'     => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:1024',
            'is_active' => 'sometimes|boolean',
        ]);

        $data = $request->only('name', 'is_active');

        if ($request->filled('name')) {
            $data['slug'] = Str::slug($request->name);
        }

        if ($request->hasFile('image')) {
            $data['image'] = $this->replaceImage($request->file('image'), 'categories', $category->image);
        }

        $category->update($data);

        return redirect()->route('admin.categories.show', $category->id)
            ->with('success', 'Kategori berhasil diupdate.');
    }

    // DELETE /admin/categories/{category}
    public function destroy(Category $category): RedirectResponse
    {
        if ($category->services()->count() > 0) {
            return back()->with('error', 'Kategori tidak bisa dihapus karena masih memiliki service.');
        }

        $this->deleteImage($category->image);
        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}

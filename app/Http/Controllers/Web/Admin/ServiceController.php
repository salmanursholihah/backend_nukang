<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Service;
use App\Traits\ImageUploadTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ServiceController extends Controller
{
    use ImageUploadTrait;

    // GET /admin/services
    public function index(Request $request): View
    {
        $query = Service::with('category:id,name');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', (bool) $request->is_active);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $services = $query->latest()->paginate($request->get('per_page', 15))->withQueryString();

        return view('admin.services.index', [
            'services'   => $services,
            'categories' => Category::orderBy('name')->get(),
            'filters'    => $request->only(['category_id', 'is_active', 'search']),
        ]);
    }

    // GET /admin/services/create
    public function create(): View
    {
        return view('admin.services.create', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    // GET /admin/services/{service}
    public function show(Service $service): View
    {
        $service->load('category:id,name,slug');

        return view('admin.services.show', [
            'service' => $service,
        ]);
    }

    // GET /admin/services/{service}/edit
    public function edit(Service $service): View
    {
        $service->load('category:id,name');

        return view('admin.services.edit', [
            'service'    => $service,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    // POST /admin/services
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'category_id'    => 'required|exists:categories,id',
            'name'           => 'required|string|max:150|unique:services,name',
            'description'    => 'nullable|string',
            'base_price'     => 'nullable|numeric|min:0',
            'price_per_unit' => 'nullable|numeric|min:0',
            'unit'           => 'nullable|string|max:30',
            'thumbnail'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active'      => 'sometimes|boolean',
        ]);

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $this->uploadImage($request->file('thumbnail'), 'services');
        }

        $service = Service::create([
            'category_id'    => $request->category_id,
            'name'           => $request->name,
            'slug'           => Str::slug($request->name),
            'description'    => $request->description,
            'base_price'     => $request->input('base_price'),
            'price_per_unit' => $request->input('price_per_unit'),
            'unit'           => $request->input('unit'),
            'thumbnail'      => $thumbnailPath,
            'is_active'      => $request->input('is_active', true),
        ]);

        return redirect()->route('admin.services.show', $service->id)
            ->with('success', 'Service berhasil dibuat.');
    }

    // PUT /admin/services/{service}
    public function update(Request $request, Service $service): RedirectResponse
    {
        $request->validate([
            'category_id'    => 'sometimes|exists:categories,id',
            'name'           => 'sometimes|string|max:150|unique:services,name,' . $service->id,
            'description'    => 'nullable|string',
            'base_price'     => 'nullable|numeric|min:0',
            'price_per_unit' => 'nullable|numeric|min:0',
            'unit'           => 'nullable|string|max:30',
            'thumbnail'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active'      => 'sometimes|boolean',
        ]);

        $data = $request->only('category_id', 'name', 'description', 'base_price', 'price_per_unit', 'unit', 'is_active');

        if ($request->filled('name')) {
            $data['slug'] = Str::slug($request->name);
        }

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $this->replaceImage($request->file('thumbnail'), 'services', $service->thumbnail);
        }

        $service->update($data);

        return redirect()->route('admin.services.show', $service->id)
            ->with('success', 'Service berhasil diupdate.');
    }

    // DELETE /admin/services/{service}
    public function destroy(Service $service): RedirectResponse
    {
        $this->deleteImage($service->thumbnail);
        $service->delete();

        return redirect()->route('admin.services.index')
            ->with('success', 'Service berhasil dihapus.');
    }
}

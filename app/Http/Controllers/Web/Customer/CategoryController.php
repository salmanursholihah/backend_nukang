<?php

namespace App\Http\Controllers\Web\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    // GET /customer/categories
    public function index(Request $request): View
    {
        $categories = Category::query()
            ->when($request->boolean('active', true), fn($q) => $q->where('is_active', true))
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            })
            ->orderBy('name')
            ->paginate($request->integer('per_page', 15))
            ->withQueryString();

        return view('customer.categories.index', [
            'categories' => $categories,
        ]);
    }

    // GET /customer/categories/{id}
    public function show(string $id): View
    {
        $category = Category::where('is_active', true)->find($id);

        abort_unless($category, 404, 'Kategori tidak ditemukan.');

        return view('customer.categories.show', [
            'category' => $category,
        ]);
    }
}
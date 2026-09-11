<?php

namespace App\Http\Controllers\Web\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\View\View;

class CategoryController extends Controller
{
    // GET /categories
    public function index(): View
    {
        $categories = Category::where('is_active', true)
            ->withCount('services')
            ->orderBy('name')
            ->get();

        return view('public.categories.index', [
            'categories' => $categories,
        ]);
    }

    // GET /categories/{category}
    public function show(Category $category): View
    {
        abort_unless($category->is_active, 404, 'Kategori tidak ditemukan.');

        $category->load(['services' => function ($q) {
            $q->where('is_active', true)->orderBy('name');
        }]);

        return view('public.categories.show', [
            'category' => $category,
        ]);
    }
}
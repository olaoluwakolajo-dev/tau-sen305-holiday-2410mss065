<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoryController extends Controller
{
    // Display all categories and their published post counts.
    public function index(): View
    {
        $categories = Category::withCount([
            'posts' => function ($query) {
                $query->where('status', 'published');
            },
        ])
            ->orderBy('name')
            ->get();

        return view('categories.index', compact('categories'));
    }

    // Redirect to posts belonging to the selected category.
    public function show(Category $category): RedirectResponse
    {
        return redirect()->route('posts.index', [
            'category' => $category->slug,
        ]);
    }
}
<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PostController extends Controller
{
    // Display published posts with search and category filtering.
    public function index(Request $request): View
    {
        $query = Post::with(['user', 'category'])
            ->where('status', 'published')
            ->latest('published_at');

        if ($request->filled('category')) {
            $query->whereHas('category', function ($categoryQuery) use ($request) {
                $categoryQuery->where('slug', $request->category);
            });
        }

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($postQuery) use ($search) {
                $postQuery->where('title', 'like', "%{$search}%")
                    ->orWhere('body', 'like', "%{$search}%");
            });
        }

        $posts = $query->paginate(10)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('posts.index', compact('posts', 'categories'));
    }

    // Display a single post.
    public function show(Post $post): View
    {
        if (
            $post->status !== 'published' &&
            auth()->id() !== $post->user_id
        ) {
            abort(404);
        }

        $post->load(['user', 'category', 'comments.user']);

        return view('posts.show', compact('post'));
    }

    // Display the post creation form.
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('posts.create', compact('categories'));
    }

    // Store a new post.
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'body' => ['required', 'string'],
            'status' => ['required', 'in:draft,published'],
        ]);

        $post = $request->user()->posts()->create([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']) . '-' . Str::lower(Str::random(8)),
            'body' => $validated['body'],
            'status' => $validated['status'],
            'published_at' => $validated['status'] === 'published'
                ? now()
                : null,
        ]);

        return redirect()->route('posts.show', $post)
            ->with('success', 'Your post has been created successfully.');
    }

    // Display the post editing form.
    public function edit(Request $request, Post $post): View
    {
        abort_unless($request->user()->id === $post->user_id, 403);

        $categories = Category::orderBy('name')->get();

        return view('posts.edit', compact('post', 'categories'));
    }

    // Update an existing post.
    public function update(Request $request, Post $post): RedirectResponse
    {
        abort_unless($request->user()->id === $post->user_id, 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'body' => ['required', 'string'],
            'status' => ['required', 'in:draft,published'],
        ]);

        $slug = $post->title !== $validated['title']
            ? Str::slug($validated['title']) . '-' . Str::lower(Str::random(8))
            : $post->slug;

        $post->update([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => $slug,
            'body' => $validated['body'],
            'status' => $validated['status'],
            'published_at' => $validated['status'] === 'published'
                ? ($post->published_at ?? now())
                : null,
        ]);

        return redirect()->route('posts.show', $post)
            ->with('success', 'Your post has been updated successfully.');
    }

    // Delete a post.
    public function destroy(Request $request, Post $post): RedirectResponse
    {
        abort_unless($request->user()->id === $post->user_id, 403);

        $post->delete();

        return redirect()->route('posts.index')
            ->with('success', 'Your post has been deleted successfully.');
    }
}
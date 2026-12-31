<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\PostResource;
use App\Models\Post;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Str;

class PostController extends Controller
{
    // GET: Retrieve published posts with search and category filtering.
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Post::with(['user', 'category'])
            ->where('status', 'published');

        // Filter posts by category slug.
        if ($request->filled('category')) {
            $query->whereHas('category', function ($categoryQuery) use ($request) {
                $categoryQuery->where('slug', $request->query('category'));
            });
        }

        // Search post titles and content.
        if ($request->filled('search')) {
            $search = trim($request->query('search'));

            $query->where(function (Builder $postQuery) use ($search) {
                $postQuery->where('title', 'like', "%{$search}%")
                    ->orWhere('body', 'like', "%{$search}%");
            });
        }

        // Limit the number of records per page.
        $perPage = min(max((int) $request->query('per_page', 10), 1), 50);

        $posts = $query->latest('published_at')
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();

        return PostResource::collection($posts);
    }

    // GET: Retrieve one published post.
    public function show(int $id): PostResource
    {
        $post = Post::with(['user', 'category', 'comments.user'])
            ->where('status', 'published')
            ->findOrFail($id);

        return new PostResource($post);
    }

    // POST: Create a new post.
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'body' => ['required', 'string'],
            'status' => ['required', 'in:draft,published'],
        ]);

        $post = $request->user('api')->posts()->create([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title'])
                . '-' . Str::lower(Str::random(8)),
            'body' => $validated['body'],
            'status' => $validated['status'],
            'published_at' => $validated['status'] === 'published'
                ? now()
                : null,
        ]);

        $post->load(['user', 'category']);

        return response()->json([
            'message' => 'Post created successfully.',
            'data' => new PostResource($post),
        ], 201);
    }

    // PUT/PATCH: Update an existing post.
    public function update(Request $request, Post $post): JsonResponse
    {
        $this->authorizeOwnership($post);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'body' => ['required', 'string'],
            'status' => ['required', 'in:draft,published'],
        ]);

        $slug = $post->title !== $validated['title']
            ? Str::slug($validated['title'])
                . '-' . Str::lower(Str::random(8))
            : $post->slug;

        $publishedAt = $validated['status'] === 'published'
            ? ($post->published_at ?? now())
            : null;

        $post->update([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => $slug,
            'body' => $validated['body'],
            'status' => $validated['status'],
            'published_at' => $publishedAt,
        ]);

        $post->load(['user', 'category']);

        return response()->json([
            'message' => 'Post updated successfully.',
            'data' => new PostResource($post),
        ], 200);
    }

    // DELETE: Delete an existing post.
    public function destroy(Post $post): JsonResponse
    {
        $this->authorizeOwnership($post);

        $post->delete();

        return response()->json([
            'message' => 'Post deleted successfully.',
        ], 200);
    }

    // Ensure users can only modify their own posts.
    private function authorizeOwnership(Post $post): void
    {
        abort_unless(
            (int) $post->user_id === (int) auth('api')->id(),
            403,
            'You are not authorized to modify this post.'
        );
    }
}
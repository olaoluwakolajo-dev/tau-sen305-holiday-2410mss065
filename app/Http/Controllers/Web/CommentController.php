<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class CommentController extends Controller
{
    // Store a comment on a published post.
    public function store(Request $request, Post $post): RedirectResponse
    {
        abort_unless($post->status === 'published', 404);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:5000'],
        ]);

        $post->comments()->create([
            'user_id' => $request->user()->id,
            'body' => $validated['body'],
        ]);

        return redirect()
            ->route('posts.show', $post)
            ->with('success', 'Your comment has been added successfully.');
    }

    // Delete a comment owned by the authenticated user.
    public function destroy(Request $request, Comment $comment): RedirectResponse
    {
        abort_unless($request->user()->id === $comment->user_id, 403);

        $postId = $comment->post_id;

        $comment->delete();

        return redirect()
            ->route('posts.show', $postId)
            ->with('success', 'Your comment has been deleted successfully.');
    }
}
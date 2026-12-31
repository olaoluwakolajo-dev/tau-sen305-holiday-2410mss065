<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\CommentResource;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CommentController extends Controller
{
    // Add a comment to a published post.
    public function store(Request $request, Post $post): JsonResponse
    {
        abort_unless($post->status === 'published', 404);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:5000'],
        ]);

        $comment = $post->comments()->create([
            'user_id' => $request->user('api')->id,
            'body' => $validated['body'],
        ]);

        $comment->load('user');

        return response()->json([
            'message' => 'Comment added successfully.',
            'data' => new CommentResource($comment),
        ], 201);
    }

    // Delete a comment owned by the authenticated user.
    public function destroy(Comment $comment): JsonResponse
    {
        abort_unless(
            (int) $comment->user_id === (int) auth('api')->id(),
            403,
            'You are not authorized to delete this comment.'
        );

        $comment->delete();

        return response()->json([
            'message' => 'Comment deleted successfully.',
        ], 200);
    }
}
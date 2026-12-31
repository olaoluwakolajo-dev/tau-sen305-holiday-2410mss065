<?php

namespace Tests\Feature\Api\V1;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommentApiTest extends TestCase
{
    use RefreshDatabase;

    private function tokenFor(User $user): string
    {
        return auth('api')->login($user);
    }

    public function test_authenticated_users_can_comment_on_published_posts(): void
    {
        $user = User::factory()->create();

        $post = Post::factory()->create([
            'status' => 'published',
            'published_at' => now(),
        ]);

        $token = $this->tokenFor($user);

        $response = $this->withToken($token)
            ->postJson("/api/v1/posts/{$post->id}/comments", [
                'body' => 'This is a useful campus discussion.',
            ]);

        $response->assertCreated()
            ->assertJsonPath('message', 'Comment added successfully.')
            ->assertJsonPath('data.user_id', $user->id)
            ->assertJsonPath('data.post_id', $post->id);

        $this->assertDatabaseHas('comments', [
            'post_id' => $post->id,
            'user_id' => $user->id,
            'body' => 'This is a useful campus discussion.',
        ]);
    }

    public function test_unauthenticated_users_cannot_create_comments(): void
    {
        $post = Post::factory()->create([
            'status' => 'published',
            'published_at' => now(),
        ]);

        $this->postJson("/api/v1/posts/{$post->id}/comments", [
            'body' => 'An unauthenticated comment.',
        ])->assertUnauthorized();
    }

    public function test_users_cannot_comment_on_draft_posts(): void
    {
        $user = User::factory()->create();

        $post = Post::factory()->create([
            'status' => 'draft',
            'published_at' => null,
        ]);

        $token = $this->tokenFor($user);

        $this->withToken($token)
            ->postJson("/api/v1/posts/{$post->id}/comments", [
                'body' => 'A comment on a draft.',
            ])
            ->assertNotFound();
    }

    public function test_comment_creation_requires_a_body(): void
    {
        $user = User::factory()->create();

        $post = Post::factory()->create([
            'status' => 'published',
            'published_at' => now(),
        ]);

        $token = $this->tokenFor($user);

        $this->withToken($token)
            ->postJson("/api/v1/posts/{$post->id}/comments", [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['body']);
    }

    public function test_users_can_delete_their_own_comments(): void
    {
        $user = User::factory()->create();

        $comment = Comment::factory()->create([
            'user_id' => $user->id,
        ]);

        $token = $this->tokenFor($user);

        $this->withToken($token)
            ->deleteJson("/api/v1/comments/{$comment->id}")
            ->assertOk()
            ->assertJsonPath(
                'message',
                'Comment deleted successfully.'
            );

        $this->assertDatabaseMissing('comments', [
            'id' => $comment->id,
        ]);
    }

    public function test_users_cannot_delete_other_users_comments(): void
    {
        $owner = User::factory()->create();
        $anotherUser = User::factory()->create();

        $comment = Comment::factory()->create([
            'user_id' => $owner->id,
        ]);

        $token = $this->tokenFor($anotherUser);

        $this->withToken($token)
            ->deleteJson("/api/v1/comments/{$comment->id}")
            ->assertForbidden();

        $this->assertDatabaseHas('comments', [
            'id' => $comment->id,
            'user_id' => $owner->id,
        ]);
    }
}

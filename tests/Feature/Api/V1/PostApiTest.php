<?php

namespace Tests\Feature\Api\V1;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostApiTest extends TestCase
{
    use RefreshDatabase;

    private function tokenFor(User $user): string
    {
        return auth('api')->login($user);
    }

    public function test_public_users_can_view_published_posts(): void
    {
        $published = Post::factory()->create([
            'status' => 'published',
            'published_at' => now(),
        ]);

        Post::factory()->create([
            'status' => 'draft',
            'published_at' => null,
        ]);

        $response = $this->getJson('/api/v1/posts');

        $response->assertOk()
            ->assertJsonFragment([
                'id' => $published->id,
                'title' => $published->title,
            ])
            ->assertJsonMissing([
                'status' => 'draft',
            ]);
    }

    public function test_users_can_search_posts(): void
    {
        $post = Post::factory()->create([
            'title' => 'University Library Study Hours',
            'status' => 'published',
            'published_at' => now(),
        ]);

        Post::factory()->create([
            'title' => 'Interfaculty Football Competition',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $this->getJson('/api/v1/posts?search=library')
            ->assertOk()
            ->assertJsonFragment([
                'id' => $post->id,
                'title' => 'University Library Study Hours',
            ])
            ->assertJsonMissing([
                'title' => 'Interfaculty Football Competition',
            ]);
    }

    public function test_users_can_filter_posts_by_category(): void
    {
        $academics = Category::factory()->create([
            'name' => 'Academics',
            'slug' => 'academics',
        ]);

        $sports = Category::factory()->create([
            'name' => 'Campus Sports',
            'slug' => 'campus-sports',
        ]);

        $academicPost = Post::factory()->create([
            'category_id' => $academics->id,
            'status' => 'published',
            'published_at' => now(),
        ]);

        Post::factory()->create([
            'category_id' => $sports->id,
            'status' => 'published',
            'published_at' => now(),
        ]);

        $this->getJson('/api/v1/posts?category=academics')
            ->assertOk()
            ->assertJsonFragment([
                'id' => $academicPost->id,
            ]);
    }

    public function test_users_can_view_a_single_published_post(): void
    {
        $post = Post::factory()->create([
            'status' => 'published',
            'published_at' => now(),
        ]);

        $this->getJson("/api/v1/posts/{$post->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $post->id)
            ->assertJsonPath('data.title', $post->title);
    }

    public function test_authenticated_users_can_create_posts(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();

        $token = $this->tokenFor($user);

        $response = $this->withToken($token)
            ->postJson('/api/v1/posts', [
                'title' => 'Students Explore Campus Innovation',
                'category_id' => $category->id,
                'body' => 'Students are developing practical skills through campus innovation activities.',
                'status' => 'published',
            ]);

        $response->assertCreated()
            ->assertJsonPath('message', 'Post created successfully.')
            ->assertJsonPath('data.user_id', $user->id);

        $this->assertDatabaseHas('posts', [
            'user_id' => $user->id,
            'title' => 'Students Explore Campus Innovation',
        ]);
    }

    public function test_users_can_update_their_own_posts(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();

        $post = Post::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
        ]);

        $token = $this->tokenFor($user);

        $this->withToken($token)
            ->putJson("/api/v1/posts/{$post->id}", [
                'title' => 'Updated Campus Article',
                'category_id' => $category->id,
                'body' => 'Updated article content for testing.',
                'status' => 'published',
            ])
            ->assertOk()
            ->assertJsonPath('message', 'Post updated successfully.')
            ->assertJsonPath('data.title', 'Updated Campus Article');

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'title' => 'Updated Campus Article',
        ]);
    }

    public function test_users_cannot_update_other_users_posts(): void
    {
        $owner = User::factory()->create();
        $anotherUser = User::factory()->create();
        $category = Category::factory()->create();

        $post = Post::factory()->create([
            'user_id' => $owner->id,
            'category_id' => $category->id,
        ]);

        $token = $this->tokenFor($anotherUser);

        $this->withToken($token)
            ->putJson("/api/v1/posts/{$post->id}", [
                'title' => 'Unauthorized Update',
                'category_id' => $category->id,
                'body' => 'Unauthorized content.',
                'status' => 'published',
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'user_id' => $owner->id,
        ]);
    }

    public function test_users_can_delete_their_own_posts(): void
    {
        $user = User::factory()->create();

        $post = Post::factory()->create([
            'user_id' => $user->id,
        ]);

        $token = $this->tokenFor($user);

        $this->withToken($token)
            ->deleteJson("/api/v1/posts/{$post->id}")
            ->assertOk()
            ->assertJsonPath('message', 'Post deleted successfully.');

        $this->assertDatabaseMissing('posts', [
            'id' => $post->id,
        ]);
    }

    public function test_post_creation_requires_valid_fields(): void
    {
        $user = User::factory()->create();
        $token = $this->tokenFor($user);

        $this->withToken($token)
            ->postJson('/api/v1/posts', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'title',
                'category_id',
                'body',
                'status',
            ]);
    }
}

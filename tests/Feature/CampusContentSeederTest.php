<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Database\Seeders\CampusContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CampusContentSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_creates_campus_sample_content(): void
    {
        $this->seed();

        $this->assertDatabaseCount('users', 3);
        $this->assertDatabaseCount('categories', 5);
        $this->assertDatabaseCount('posts', 12);
        $this->assertDatabaseCount('comments', 16);

        $this->assertSame(
            8,
            Post::where('status', 'published')->count()
        );

        $this->assertSame(
            4,
            Post::where('status', 'draft')->count()
        );
    }

    public function test_database_seeder_does_not_create_duplicates_when_repeated(): void
    {
        $this->seed();
        $this->seed();

        $this->assertDatabaseCount('users', 3);
        $this->assertDatabaseCount('categories', 5);
        $this->assertDatabaseCount('posts', 12);
        $this->assertDatabaseCount('comments', 16);
    }

    public function test_campus_seeder_preserves_unrelated_records(): void
    {
        $existingUser = User::factory()->create([
            'name' => 'Existing Blog Member',
            'email' => 'existing-member@example.test',
        ]);

        $existingCategory = Category::factory()->create();

        $existingPost = Post::factory()->create([
            'user_id' => $existingUser->id,
            'category_id' => $existingCategory->id,
        ]);

        $existingComment = Comment::factory()->create([
            'post_id' => $existingPost->id,
            'user_id' => $existingUser->id,
        ]);

        $this->seed(CampusContentSeeder::class);

        $this->assertDatabaseHas('users', [
            'id' => $existingUser->id,
            'name' => 'Existing Blog Member',
            'email' => 'existing-member@example.test',
        ]);

        $this->assertDatabaseHas('categories', [
            'id' => $existingCategory->id,
        ]);

        $this->assertDatabaseHas('posts', [
            'id' => $existingPost->id,
            'user_id' => $existingUser->id,
        ]);

        $this->assertDatabaseHas('comments', [
            'id' => $existingComment->id,
            'post_id' => $existingPost->id,
            'user_id' => $existingUser->id,
        ]);
    }
}

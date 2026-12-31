<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Prevent duplicate sample records when seeding again.
        if (
            User::exists() ||
            Category::exists() ||
            Post::exists() ||
            Comment::exists()
        ) {
            $this->command->info('Sample data already exists. Seeding skipped.');
            return;
        }

        // Create 5 sample categories.
        $categories = Category::factory()->count(5)->create();

        // Create 3 sample users.
        $users = User::factory()->count(3)->create();

        // Create 8 published posts.
        $publishedPosts = Post::factory()
            ->count(8)
            ->create([
                'status' => 'published',
                'user_id' => $users->random()->id,
                'category_id' => $categories->random()->id,
                'published_at' => now(),
            ]);

        // Create 4 draft posts.
        Post::factory()
            ->count(4)
            ->create([
                'status' => 'draft',
                'published_at' => null,
                'user_id' => $users->random()->id,
                'category_id' => $categories->random()->id,
            ]);

        // Add comments to published posts.
        foreach ($publishedPosts as $post) {
            Comment::factory()
                ->count(2)
                ->create([
                    'post_id' => $post->id,
                    'user_id' => $users->random()->id,
                ]);
        }

        $this->command->info('Blog sample data created successfully.');
    }
}
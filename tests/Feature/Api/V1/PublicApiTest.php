<?php

namespace Tests\Feature\Api\V1;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_health_endpoint_returns_successful_response(): void
    {
        $this->getJson('/api/v1/health')
            ->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'TAU SEN 305 API is running.',
            ]);
    }

    public function test_categories_are_accessible_without_authentication(): void
    {
        Category::factory()->create([
            'name' => 'Academics',
            'slug' => 'academics',
        ]);

        $this->getJson('/api/v1/categories')
            ->assertOk()
            ->assertJsonFragment([
                'name' => 'Academics',
                'slug' => 'academics',
            ]);
    }
}

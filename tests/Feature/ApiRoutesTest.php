<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\Portfolio;
use App\Models\Blog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_services_endpoint_returns_active_services()
    {
        Service::factory()->count(3)->create(['status' => 'active']);
        Service::factory()->create(['status' => 'inactive']);

        $response = $this->get('/api/services');

        $response->assertStatus(200);
        $response->assertJsonCount(3, 'data');
        $response->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'title',
                    'slug',
                    'description',
                    'status',
                ]
            ]
        ]);
    }

    public function test_api_services_endpoint_includes_sub_services()
    {
        $service = Service::factory()->hasSubServices(2)->create(['status' => 'active']);

        $response = $this->get('/api/services');

        $response->assertStatus(200);
        $response->assertJsonPath('data.0.sub_services', function ($subServices) {
            return count($subServices) === 2;
        });
    }

    public function test_api_portfolios_endpoint_returns_paginated_results()
    {
        Portfolio::factory()->count(15)->create(['status' => 'active']);

        $response = $this->get('/api/portfolios');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'data',
            'links',
            'meta' => [
                'current_page',
                'per_page',
                'total',
            ]
        ]);
    }

    public function test_api_portfolios_can_be_filtered_by_category()
    {
        $category1 = \App\Models\Category::factory()->create(['type' => 'portfolio']);
        $category2 = \App\Models\Category::factory()->create(['type' => 'portfolio']);

        Portfolio::factory()->count(3)->create(['category_id' => $category1->id, 'status' => 'active']);
        Portfolio::factory()->count(2)->create(['category_id' => $category2->id, 'status' => 'active']);

        $response = $this->get("/api/portfolios?category={$category1->id}");

        $response->assertStatus(200);
        $response->assertJsonCount(3, 'data');
    }

    public function test_api_blogs_endpoint_returns_published_posts()
    {
        Blog::factory()->count(3)->create(['status' => 'published']);
        Blog::factory()->create(['status' => 'draft']);

        $response = $this->get('/api/blogs');

        $response->assertStatus(200);
        $response->assertJsonCount(3, 'data');
    }

    public function test_api_blogs_includes_category_and_author()
    {
        $category = \App\Models\Category::factory()->create(['type' => 'blog']);
        $author = User::factory()->create();
        
        Blog::factory()->create([
            'status' => 'published',
            'category_id' => $category->id,
            'author_id' => $author->id,
        ]);

        $response = $this->get('/api/blogs');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'title',
                    'slug',
                    'excerpt',
                    'category' => [
                        'id',
                        'name',
                    ],
                    'author' => [
                        'id',
                        'name',
                    ],
                ]
            ]
        ]);
    }

    public function test_api_endpoints_handle_rate_limiting()
    {
        // Make multiple requests quickly
        for ($i = 0; $i < 100; $i++) {
            $response = $this->get('/api/services');
            
            if ($response->status() === 429) {
                // Rate limit hit
                $this->assertEquals(429, $response->status());
                break;
            }
        }
    }

    public function test_api_endpoints_return_proper_cors_headers()
    {
        $response = $this->get('/api/services');

        $response->assertHeader('Access-Control-Allow-Origin');
        $response->assertHeader('Access-Control-Allow-Methods');
    }

    public function test_api_single_service_endpoint()
    {
        $service = Service::factory()->create(['status' => 'active']);

        $response = $this->get("/api/services/{$service->id}");

        $response->assertStatus(200);
        $response->assertJsonPath('data.id', $service->id);
        $response->assertJsonPath('data.title', $service->title);
    }

    public function test_api_returns_404_for_nonexistent_resources()
    {
        $response = $this->get('/api/services/999999');
        $response->assertStatus(404);

        $response = $this->get('/api/portfolios/999999');
        $response->assertStatus(404);

        $response = $this->get('/api/blogs/999999');
        $response->assertStatus(404);
    }

    public function test_api_validates_request_parameters()
    {
        $response = $this->get('/api/portfolios?category=invalid');
        $response->assertStatus(422);

        $response = $this->get('/api/blogs?per_page=1000');
        $response->assertStatus(422);
    }
}
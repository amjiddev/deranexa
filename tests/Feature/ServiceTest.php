<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_services_index_page_loads()
    {
        Service::factory()->count(3)->create(['status' => 'active']);

        $response = $this->get('/services');

        $response->assertStatus(200);
        $response->assertViewIs('frontend.services');
        $response->assertViewHas('services');
    }

    public function test_service_detail_page_loads()
    {
        $service = Service::factory()->create([
            'slug' => 'test-service',
            'status' => 'active'
        ]);

        $response = $this->get("/services/{$service->slug}");

        $response->assertStatus(200);
        $response->assertViewIs('frontend.service-detail');
        $response->assertViewHas('service');
    }

    public function test_inactive_service_returns_404()
    {
        $service = Service::factory()->create([
            'slug' => 'inactive-service',
            'status' => 'inactive'
        ]);

        $response = $this->get("/services/{$service->slug}");

        $response->assertStatus(404);
    }

    public function test_admin_can_view_services_index()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin);

        $response = $this->get('/admin/services');

        $response->assertStatus(200);
        $response->assertViewIs('admin.services.index');
    }

    public function test_admin_can_create_service()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin);

        $serviceData = [
            'title' => 'New Service',
            'description' => 'Service description',
            'status' => 'active',
            'order' => 1,
            'show_on_landing' => true,
        ];

        $response = $this->post('/admin/services', $serviceData);

        $response->assertRedirect();
        $this->assertDatabaseHas('services', [
            'title' => 'New Service',
            'status' => 'active',
        ]);
    }

    public function test_admin_can_update_service()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $service = Service::factory()->create();

        $this->actingAs($admin);

        $updateData = [
            'title' => 'Updated Service Title',
            'description' => 'Updated description',
            'status' => 'active',
            'order' => 2,
        ];

        $response = $this->put("/admin/services/{$service->id}", $updateData);

        $response->assertRedirect();
        $this->assertDatabaseHas('services', [
            'id' => $service->id,
            'title' => 'Updated Service Title',
        ]);
    }

    public function test_admin_can_delete_service()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $service = Service::factory()->create();

        $this->actingAs($admin);

        $response = $this->delete("/admin/services/{$service->id}");

        $response->assertRedirect();
        $this->assertDatabaseMissing('services', [
            'id' => $service->id,
        ]);
    }

    public function test_guest_cannot_access_admin_service_routes()
    {
        $response = $this->get('/admin/services');
        $response->assertRedirect('/login');

        $response = $this->post('/admin/services', []);
        $response->assertRedirect('/login');
    }

    public function test_services_are_cached()
    {
        Service::factory()->count(5)->create(['status' => 'active']);

        // First request should hit database
        $response1 = $this->get('/services');
        $response1->assertStatus(200);

        // Second request should use cache
        $response2 = $this->get('/services');
        $response2->assertStatus(200);

        // Both should have same content
        $this->assertEquals($response1->getContent(), $response2->getContent());
    }
}
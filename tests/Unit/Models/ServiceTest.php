<?php

namespace Tests\Unit\Models;

use App\Models\Service;
use App\Models\SubService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_service_can_be_created()
    {
        $service = Service::create([
            'title' => 'Test Service',
            'slug' => 'test-service',
            'description' => 'Test description',
            'status' => 'active',
            'order' => 1,
        ]);

        $this->assertDatabaseHas('services', [
            'title' => 'Test Service',
            'slug' => 'test-service',
            'status' => 'active',
        ]);
    }

    public function test_service_has_sub_services_relationship()
    {
        $service = Service::factory()->create();
        $subService = SubService::factory()->create(['service_id' => $service->id]);

        $this->assertTrue($service->subServices->contains($subService));
    }

    public function test_service_active_scope()
    {
        Service::factory()->create(['status' => 'active']);
        Service::factory()->create(['status' => 'inactive']);

        $activeServices = Service::active()->get();

        $this->assertCount(1, $activeServices);
        $this->assertEquals('active', $activeServices->first()->status);
    }

    public function test_service_show_on_landing_scope()
    {
        Service::factory()->create(['show_on_landing' => true, 'status' => 'active']);
        Service::factory()->create(['show_on_landing' => false, 'status' => 'active']);

        $landingServices = Service::showOnLanding()->get();

        $this->assertCount(1, $landingServices);
        $this->assertTrue($landingServices->first()->show_on_landing);
    }

    public function test_service_ordered_scope()
    {
        Service::factory()->create(['order' => 2]);
        Service::factory()->create(['order' => 1]);

        $orderedServices = Service::ordered()->get();

        $this->assertEquals(1, $orderedServices->first()->order);
        $this->assertEquals(2, $orderedServices->last()->order);
    }

    public function test_service_slug_is_generated_automatically()
    {
        $service = new Service([
            'title' => 'Test Service Title',
            'description' => 'Test description',
            'status' => 'active',
        ]);

        $service->save();

        $this->assertNotEmpty($service->slug);
        $this->assertStringContainsString('test-service-title', $service->slug);
    }

    public function test_service_cache_is_cleared_on_update()
    {
        $service = Service::factory()->create();
        
        // Simulate cache
        cache(['services_with_subservices' => 'cached_data']);
        $this->assertEquals('cached_data', cache('services_with_subservices'));

        // Update service should clear cache through observer
        $service->update(['title' => 'Updated Title']);
        
        // Cache should be cleared (will be null since observer clears it)
        $this->assertNull(cache('services_with_subservices'));
    }
}
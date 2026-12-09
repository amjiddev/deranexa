<?php

namespace Tests\Feature;

use App\Models\GeneralSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SearchEngineVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_save_search_engine_verification_codes_for_public_site_head(): void
    {
        $permission = Permission::firstOrCreate([
            'name' => 'manage_settings',
            'guard_name' => 'web',
        ]);
        $role = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);
        $role->givePermissionTo($permission);

        $user = User::factory()->create();
        $user->assignRole($role);
        $this->actingAs($user);

        $this->get(route('admin.settings.search-engine-verification.edit'))
            ->assertOk()
            ->assertSee('Search Engine Verification');

        $this->patch(route('admin.settings.search-engine-verification.update'), [
            'google_site_verification' => 'invalid token',
            'bing_site_verification' => null,
        ])->assertSessionHasErrors('google_site_verification');

        Cache::put(GeneralSetting::CACHE_KEY, GeneralSetting::getInstance());
        $response = $this->patch(route('admin.settings.search-engine-verification.update'), [
            'google_site_verification' => 'google-verification-token',
            'bing_site_verification' => 'bing-verification-token',
        ]);

        $response->assertRedirect(route('admin.settings.search-engine-verification.edit'));
        $this->assertFalse(Cache::has(GeneralSetting::CACHE_KEY));
        $this->assertDatabaseHas('general_settings', [
            'google_site_verification' => 'google-verification-token',
            'bing_site_verification' => 'bing-verification-token',
        ]);

        $this->get('/about')
            ->assertOk()
            ->assertSee('<meta name="google-site-verification" content="google-verification-token">', false)
            ->assertSee('<meta name="msvalidate.01" content="bing-verification-token">', false);
    }

    public function test_verification_settings_are_admin_only_and_not_a_public_page(): void
    {
        $this->get(route('admin.settings.search-engine-verification.edit'))
            ->assertRedirect(route('login'));

        $this->get('/search-engine-verification')->assertNotFound();
    }
}

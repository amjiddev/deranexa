<?php

namespace Tests\Feature;

use App\Models\GeneralSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RobotsTxtTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_robots_txt_uses_the_default_rules_until_customized(): void
    {
        $response = $this->get('/robots.txt');

        $response->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSee('User-agent: *', false)
            ->assertSee('Disallow: /admin', false)
            ->assertSee('Sitemap: ' . url('/sitemap.xml'), false)
            ->assertSee('User-agent: MJ12bot', false)
            ->assertDontSee('Disallow: /storage', false)
            ->assertDontSee('Disallow: /vendor', false)
            ->assertDontSee('Crawl-delay:', false)
            ->assertDontSee('User-agent: Googlebot', false)
            ->assertDontSee('User-agent: Bingbot', false)
            ->assertDontSee('User-agent: Slurp', false)
            ->assertDontSee('User-agent: msnbot', false)
            ->assertDontSee('User-agent: AhrefsBot', false)
            ->assertDontSee('User-agent: SemrushBot', false)
            ->assertDontSee('User-agent: GPTBot', false)
            ->assertDontSee('User-agent: CCBot', false)
            ->assertDontSee('User-agent: Google-Extended', false)
            ->assertDontSee('User-agent: anthropic-ai', false)
            ->assertDontSee('Disallow: /*.json$', false)
            ->assertDontSee('{sitemap_url}', false);
    }

    public function test_public_robots_txt_uses_the_latest_admin_content(): void
    {
        GeneralSetting::create([
            'site_name' => 'DeraNexa',
            'site_email' => 'info@example.com',
            'robots_txt' => "User-agent: *\nDisallow: /private\n",
        ]);

        $response = $this->get('/robots.txt');

        $response->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSee('Disallow: /private', false)
            ->assertDontSee('Disallow: /admin', false);
    }

    public function test_admin_can_update_robots_txt_content(): void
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

        $this->get(route('admin.settings.robots.edit'))
            ->assertOk()
            ->assertSee('Robots.txt content');

        $content = "User-agent: *\nDisallow: /new-rule\n";
        $response = $this->patch(route('admin.settings.robots.update'), [
            'robots_txt' => $content,
        ]);

        $response->assertRedirect(route('admin.settings.robots.edit'));
        $this->assertDatabaseHas('general_settings', ['robots_txt' => $content]);
        $this->get('/robots.txt')->assertSee('Disallow: /new-rule', false);
    }
}

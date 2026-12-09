<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\CaseStudy;
use App\Models\GeneralSetting;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SeoAnalyticsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_seo_health_and_metadata_issues_for_published_content(): void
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

        Blog::factory()->published()->create([
            'title' => 'Incomplete SEO article',
            'meta_title' => null,
            'meta_description' => null,
        ]);
        Service::factory()->create([
            'meta_title' => 'Complete service title',
            'meta_description' => 'Complete service description.',
        ]);
        CaseStudy::factory()->inactive()->create([
            'meta_title' => null,
            'meta_description' => null,
        ]);

        Http::fake([
            url('/') => Http::response('<html><head></head><body></body></html>', 200),
            url('/ads.txt') => Http::response('', 200),
            url('/sitemap.xml') => Http::response(
                '<?xml version="1.0"?><urlset><url><loc>https://example.com/</loc></url></urlset>',
                200,
                ['Content-Type' => 'application/xml']
            ),
        ]);

        $this->actingAs($user)
            ->get(route('admin.seo-analytics.index'))
            ->assertOk()
            ->assertSee('SEO Analytics &amp; Tracking', false)
            ->assertSee('Published blog posts')
            ->assertSee('Incomplete SEO article')
            ->assertSee('Missing meta title, Missing meta description')
            ->assertSee('Open Google Search Console')
            ->assertSee('Google Analytics visitor data is not currently imported');
    }

    public function test_seo_analytics_is_restricted_to_administrators(): void
    {
        $this->get(route('admin.seo-analytics.index'))
            ->assertRedirect(route('login'));
    }

    public function test_bot_specific_robots_block_does_not_flag_all_crawlers(): void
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

        GeneralSetting::getInstance()->update([
            'robots_txt' => "User-agent: *\nAllow: /\n\nUser-agent: MJ12bot\nDisallow: /",
        ]);

        Http::fake([
            url('/') => Http::response('<html><head></head><body></body></html>', 200),
            url('/ads.txt') => Http::response('', 200),
            url('/sitemap.xml') => Http::response(
                '<?xml version="1.0"?><urlset><url><loc>https://example.com/</loc></url></urlset>',
                200,
                ['Content-Type' => 'application/xml']
            ),
        ]);

        $this->actingAs($user)
            ->get(route('admin.seo-analytics.index'))
            ->assertOk()
            ->assertSee('No global crawl block')
            ->assertSee('bot-specific blocks do not trigger this warning.');
    }
}

<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\SitemapEntry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitemapTest extends TestCase
{
    use RefreshDatabase;

    public function test_xml_sitemap_uses_admin_entries_and_omits_inactive_urls(): void
    {
        SitemapEntry::create([
            'title' => 'Custom landing page',
            'url' => '/campaign',
            'changefreq' => 'daily',
            'priority' => 0.6,
            'lastmod' => '2026-10-19',
            'images' => ['/images/campaign.jpg'],
            'is_active' => true,
        ]);

        SitemapEntry::create([
            'title' => 'Hidden page',
            'url' => '/hidden',
            'changefreq' => 'weekly',
            'priority' => 0.3,
            'is_active' => false,
        ]);

        $response = $this->get('/sitemap.xml');

        $response->assertOk()
            ->assertHeader('Content-Type', 'application/xml')
            ->assertSee('<loc>' . url('/campaign') . '</loc>', false)
            ->assertSee('<changefreq>daily</changefreq>', false)
            ->assertSee('<priority>0.6</priority>', false)
            ->assertSee('<lastmod>2026-10-19T00:00:00+00:00</lastmod>', false)
            ->assertSee('<image:loc>' . url('/images/campaign.jpg') . '</image:loc>', false)
            ->assertDontSee(url('/hidden'), false)
            ->assertSee('<loc>' . route('home') . '</loc>', false);
    }

    public function test_xml_sitemap_omits_duplicate_blog_content(): void
    {
        $content = "Manufacturing lessons\n\nThe same article content.";
        $publishedAt = now();

        Blog::factory()->published()->create([
            'slug' => 'digital-transformation-in-manufacturing-lessons-from-the-field',
            'content' => $content,
            'published_date' => $publishedAt,
            'created_at' => $publishedAt,
            'updated_at' => $publishedAt,
        ]);

        Blog::factory()->published()->create([
            'slug' => 'digital-transformation-in-manufacturing-lessons-from-the-fiel',
            'content' => str_replace("\n", "\r\n", $content),
            'published_date' => $publishedAt,
            'created_at' => $publishedAt,
            'updated_at' => $publishedAt,
        ]);

        $response = $this->get('/sitemap.xml');

        $response->assertOk()
            ->assertSee('<loc>' . route('blog.detail', 'digital-transformation-in-manufacturing-lessons-from-the-field') . '</loc>', false)
            ->assertDontSee(route('blog.detail', 'digital-transformation-in-manufacturing-lessons-from-the-fiel'), false);
    }
}

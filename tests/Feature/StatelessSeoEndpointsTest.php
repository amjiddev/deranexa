<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class StatelessSeoEndpointsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (! Schema::hasTable('general_settings')) {
            Schema::create('general_settings', function (Blueprint $table): void {
                $table->id();
                $table->text('robots_txt')->nullable();
            });
        }

        if (! Schema::hasTable('sitemap_entries')) {
            Schema::create('sitemap_entries', function (Blueprint $table): void {
                $table->id();
                $table->string('url');
                $table->boolean('is_active')->default(true);
                $table->string('changefreq')->nullable();
                $table->float('priority')->nullable();
                $table->date('lastmod')->nullable();
                $table->json('images')->nullable();
            });
        }

        if (! Schema::hasTable('services')) {
            Schema::create('services', function (Blueprint $table): void {
                $table->id();
                $table->string('slug');
                $table->string('status');
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('case_studies')) {
            Schema::create('case_studies', function (Blueprint $table): void {
                $table->id();
                $table->string('slug');
                $table->string('status');
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('blogs')) {
            Schema::create('blogs', function (Blueprint $table): void {
                $table->id();
                $table->string('slug');
                $table->string('status');
                $table->text('content')->nullable();
                $table->timestamp('published_date')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    public function test_robots_txt_is_stateless_and_publicly_cached(): void
    {
        $this->get('/robots.txt')
            ->assertOk()
            ->assertHeaderMissing('Set-Cookie')
            ->assertHeaderContains('Cache-Control', 'public')
            ->assertHeaderContains('Cache-Control', 'max-age=3600');
    }

    public function test_sitemap_xml_is_stateless_and_publicly_cached(): void
    {
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeaderMissing('Set-Cookie')
            ->assertHeaderContains('Cache-Control', 'public')
            ->assertHeaderContains('Cache-Control', 'max-age=3600');
    }
}

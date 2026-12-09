<?php

namespace Tests\Feature;

use App\Models\AboutPageSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AboutPageCmsTest extends TestCase
{
    use RefreshDatabase;

    public function test_about_page_renders_dynamic_values_and_engagement_content(): void
    {
        AboutPageSettings::create([
            'hero_title' => 'About Our Studio',
            'hero_description' => 'We build digital experiences with purpose.',
            'welcome_title' => 'Welcome to Our Team',
            'welcome_description' => 'A custom message from the CMS.',
            'engagement_content' => '<p>We handle discovery and delivery with care.</p>',
            'values_content' => [
                ['title' => 'Clarity', 'description' => 'Clear communication and focused execution.'],
                ['title' => 'Trust', 'description' => 'We build lasting relationships.'],
            ],
            'values_description' => 'These values guide every project.',
            'show_team' => false,
        ]);

        $response = $this->get('/about');

        $response->assertOk();
        $response->assertSee('We handle discovery and delivery with care.');
        $response->assertSee('A custom message from the CMS.');
        $response->assertSee('Clarity');
        $response->assertSee('These values guide every project.');
    }
}

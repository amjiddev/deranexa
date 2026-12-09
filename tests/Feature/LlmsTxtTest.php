<?php

namespace Tests\Feature;

use App\Support\LlmsContentGenerator;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class LlmsTxtTest extends TestCase
{
    public function test_public_llms_txt_is_plain_text_and_contains_the_site_name(): void
    {
        Cache::put(
            LlmsContentGenerator::CACHE_KEY,
            "# Example Site\n\n> A clear site summary.\n",
            now()->addMinutes(5)
        );

        $this->get(route('llms'))
            ->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=utf-8')
            ->assertHeaderContains('Cache-Control', 'public')
            ->assertHeaderContains('Cache-Control', 'max-age=3600')
            ->assertHeaderMissing('Set-Cookie')
            ->assertSee('# Example Site', false)
            ->assertSee('> A clear site summary.', false);
    }

    public function test_llms_settings_page_requires_authentication(): void
    {
        $this->get(route('admin.settings.llms.edit'))
            ->assertRedirect(route('login'));
    }
}

<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Blade;
use DOMDocument;
use DOMXPath;
use Tests\TestCase;

class AdSenseConsentTest extends TestCase
{
    public function test_ad_unit_markup_is_deferred_until_marketing_consent(): void
    {
        config(['services.adsense.enabled' => true]);

        $markup = Blade::render(
            '<x-adsense-ad adSlot="1234567890" adClient="ca-pub-1234567890123456" />',
        );

        $this->assertStringContainsString('data-adsense-ad', $markup);
        $this->assertStringNotContainsString('<ins', $markup);
        $this->assertStringNotContainsString('adsbygoogle.js', $markup);
    }

    public function test_placeholder_ad_ids_do_not_render_an_ad_container(): void
    {
        config(['services.adsense.enabled' => true]);

        $markup = Blade::render(
            '<x-adsense-ad adSlot="0000000000" adClient="ca-pub-xxxxxxxxxxxxxxxx" />',
        );

        $this->assertStringNotContainsString('data-adsense-ad', $markup);
    }

    public function test_cookie_consent_javascript_is_not_rendered_as_page_text(): void
    {
        $markup = Blade::render("@include('components.premium-cookie-consent')");
        $document = new DOMDocument;
        $previousErrorMode = libxml_use_internal_errors(true);
        $document->loadHTML($markup);
        libxml_clear_errors();
        libxml_use_internal_errors($previousErrorMode);
        $xpath = new DOMXPath($document);

        $this->assertStringContainsString('x-data="premiumCookieConsent()"', $markup);
        $this->assertStringContainsString('.cookie-consent-modal', $markup);
        $this->assertStringContainsString('bottom: 0;', $markup);
        $this->assertStringContainsString('background: rgba(27, 27, 27, 0.98);', $markup);
        $this->assertStringContainsString('class="cookie-btn cookie-btn-primary"', $markup);
        $this->assertStringContainsString('class="cookie-btn cookie-btn-secondary"', $markup);
        $this->assertSame(
            0,
            $xpath->query('//body//text()[not(ancestor::script) and (contains(., "validAds") or contains(., "window.__adsenseLoaded"))]')->length
        );
    }
}

<?php

namespace Tests\Unit\Support;

use App\Support\HtmlSanitizer;
use PHPUnit\Framework\TestCase;

class HtmlSanitizerTest extends TestCase
{
    public function test_it_preserves_safe_markup_and_removes_unsafe_elements_and_attributes(): void
    {
        $html = '<p onclick="alert(1)">Safe <strong>answer</strong><script>alert(2)</script>'
            . '<a href="javascript:alert(3)">unsafe link</a>'
            . '<a href="https://example.com" target="_blank">safe link</a></p>';

        $this->assertSame(
            '<p>Safe <strong>answer</strong><a>unsafe link</a><a href="https://example.com">safe link</a></p>',
            HtmlSanitizer::sanitize($html),
        );
    }
}

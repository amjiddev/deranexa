<?php

namespace Tests\Unit\Support;

use App\Support\LlmsContentGenerator;
use PHPUnit\Framework\TestCase;

class LlmsContentGeneratorTest extends TestCase
{
    public function test_it_strips_markup_and_truncates_at_a_word_boundary(): void
    {
        $description = "## Heading\n\n<p><strong>Bold words</strong> with [a useful link](https://example.com) and "
            .str_repeat('additional content ', 15);

        $cleaned = (new LlmsContentGenerator)->cleanDescription($description);

        $this->assertLessThanOrEqual(160, mb_strlen($cleaned));
        $this->assertStringStartsWith('Heading Bold words with a useful link and additional content', $cleaned);
        $this->assertStringEndsWith('…', $cleaned);
        $this->assertDoesNotMatchRegularExpression('/^#/', $cleaned);
        $this->assertDoesNotMatchRegularExpression('/\*\*|\[[^\]]+\]\(/', $cleaned);
        $this->assertMatchesRegularExpression('/(?:additional|content)…$/u', $cleaned);
    }

    public function test_it_stops_at_the_last_word_boundary_before_character_160(): void
    {
        $cleaned = (new LlmsContentGenerator)->cleanDescription(str_repeat('complete ', 30));

        $this->assertSame(rtrim(str_repeat('complete ', 17)).'…', $cleaned);
        $this->assertLessThanOrEqual(160, mb_strlen($cleaned));
        $this->assertSame(1, substr_count($cleaned, '…'));
    }

    public function test_it_cuts_a_single_long_word_at_160_characters(): void
    {
        $description = str_repeat('a', 200);

        $cleaned = (new LlmsContentGenerator)->cleanDescription($description);

        $this->assertSame(str_repeat('a', 160).'…', $cleaned);
        $this->assertSame(161, mb_strlen($cleaned));
        $this->assertSame(1, substr_count($cleaned, '…'));
    }
}

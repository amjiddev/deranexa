<?php

namespace Tests\Feature;

use Tests\TestCase;

class AdsTxtTest extends TestCase
{
    public function test_ads_txt_returns_the_publisher_record(): void
    {
        $this->get('/ads.txt')
            ->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSeeText('google.com, pub-6622968716122106, DIRECT, f08c47fec0942fa0');
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sitemap_entries', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->string('url', 2048);
            $table->string('changefreq', 20)->default('weekly');
            $table->decimal('priority', 2, 1)->default(0.5);
            $table->date('lastmod')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('is_active');
        });

        $now = now();
        DB::table('sitemap_entries')->insert(array_map(
            fn (array $entry) => [
                'title' => $entry[0],
                'url' => $entry[1],
                'changefreq' => $entry[2],
                'priority' => $entry[3],
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                ['Home', '/', 'weekly', 1.0],
                ['About', '/about', 'monthly', 0.9],
                ['Services', '/services', 'weekly', 0.9],
                ['Portfolio', '/portfolio', 'weekly', 0.8],
                ['Blog', '/blog', 'daily', 0.8],
                ['Case Studies', '/case-studies', 'weekly', 0.8],
                ['Contact', '/contact', 'monthly', 0.7],
                ['Privacy Policy', '/legal/privacy-policy', 'yearly', 0.5],
                ['Terms and Conditions', '/legal/terms-and-conditions', 'yearly', 0.5],
                ['Disclaimer', '/legal/disclaimer', 'yearly', 0.5],
            ],
        ));
    }

    public function down(): void
    {
        Schema::dropIfExists('sitemap_entries');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!DB::table('sitemap_entries')->where('url', '/team')->exists()) {
            DB::table('sitemap_entries')->insert([
                'title' => 'Team',
                'url' => '/team',
                'changefreq' => 'monthly',
                'priority' => 0.7,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('sitemap_entries')->where('url', '/team')->delete();
    }
};

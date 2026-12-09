<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('team_page_settings', function (Blueprint $table) {
            $table->id();

            // Hero Section
            $table->string('hero_title')->default('Meet Our Team');
            $table->text('hero_description');
            $table->string('hero_image')->nullable();
            $table->boolean('show_hero')->default(true);

            // Display Settings
            $table->integer('items_per_page')->default(12);
            $table->string('display_layout')->default('grid'); // grid or list

            // General
            $table->json('sections_config')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('team_page_settings');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('brand_we_carries', function (Blueprint $table) {
            $table->id();
            $table->string('brand_name');
            $table->string('logo')->nullable();
            $table->string('website_url')->nullable();
            $table->unsignedSmallInteger('order')->default(0)->index();
            $table->enum('status', ['active', 'inactive'])->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('brand_we_carries');
    }
};

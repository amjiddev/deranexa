<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sub_services', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique()->index();
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete();
            $table->text('description')->nullable();
            $table->string('icon')->nullable();
            $table->boolean('show_on_landing')->default(false)->index();
            $table->unsignedSmallInteger('order')->default(0)->index();
            $table->enum('status', ['active', 'inactive'])->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sub_services');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('type', 50); // 'page_settings', 'user_profile', 'question', 'contact_inquiry', 'project_request', 'email_subscription', 'blog_post'
            $table->string('title', 191);
            $table->text('message')->nullable();
            $table->string('action_url', 191)->nullable();
            $table->integer('related_id')->nullable(); // id of the related resource
            $table->string('icon', 50)->default('fa-bell');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
            
            $table->index(['user_id', 'is_read']);
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};

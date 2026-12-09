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
        Schema::create('attendance_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('performed_by_id')->nullable()->constrained('users')->onDelete('set null');
            
            // Action details
            $table->string('action'); // clock_in, clock_out, break_start, break_end, correction, approval, rejection
            $table->string('entity_type')->nullable(); // attendance, attendance_request, etc.
            $table->unsignedBigInteger('entity_id')->nullable();
            
            // Change details
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->text('notes')->nullable();
            
            // IP and device info
            $table->string('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            $table->string('device_type')->nullable(); // web, mobile, api
            
            // Security flags
            $table->boolean('flagged_as_suspicious')->default(false);
            $table->string('suspicious_reason')->nullable();
            
            $table->timestamps();
            
            // Indexes
            $table->index(['user_id', 'action']);
            $table->index(['performed_by_id']);
            $table->index('action');
            $table->index('flagged_as_suspicious');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_audit_logs');
    }
};

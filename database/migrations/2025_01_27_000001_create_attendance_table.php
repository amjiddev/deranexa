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
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->date('date')->index();
            $table->timestamp('clock_in')->nullable();
            $table->timestamp('clock_out')->nullable();
            $table->decimal('total_hours', 8, 2)->nullable()->default(0);
            $table->decimal('break_duration', 8, 2)->nullable()->default(0);
            $table->enum('status', ['present', 'absent', 'late', 'on_leave', 'half_day'])->default('absent');
            $table->json('location_in')->nullable();
            $table->json('location_out')->nullable();
            $table->string('ip_address_in')->nullable();
            $table->string('ip_address_out')->nullable();
            $table->string('device_type')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            // Unique constraint: one attendance record per user per day
            $table->unique(['user_id', 'date']);
            $table->index(['date', 'status']);
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};

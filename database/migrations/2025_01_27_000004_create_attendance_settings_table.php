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
        Schema::create('attendance_settings', function (Blueprint $table) {
            $table->id();
            $table->time('standard_start_time')->default('09:00');
            $table->time('standard_end_time')->default('18:00');
            $table->integer('break_duration_minutes')->default(60);
            $table->integer('grace_period_minutes')->default(15);
            $table->integer('overtime_threshold_hours')->default(8);
            $table->integer('min_work_hours')->default(4);
            $table->integer('max_work_hours')->default(12);
            $table->boolean('auto_clockout_enabled')->default(false);
            $table->time('auto_clockout_time')->nullable();
            $table->boolean('auto_clockout_reminder')->default(true);
            $table->integer('auto_clockout_reminder_minutes')->default(30);
            $table->boolean('gps_tracking_enabled')->default(false);
            $table->integer('office_geofence_radius_meters')->default(500);
            $table->boolean('ip_tracking_enabled')->default(false);
            $table->json('weekend_days')->nullable();
            $table->json('notifications_config')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_settings');
    }
};

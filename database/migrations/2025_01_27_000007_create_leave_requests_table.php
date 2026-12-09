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
        Schema::create('leave_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('approver_id')->nullable()->constrained('users')->onDelete('set null');
            
            // Leave details
            $table->date('start_date');
            $table->date('end_date');
            $table->string('type')->default('annual'); // annual, sick, personal, public_holiday, other
            $table->text('reason')->nullable();
            $table->integer('days_requested')->default(1);
            
            // Status
            $table->string('status')->default('pending'); // pending, approved, rejected, cancelled
            $table->text('approver_comment')->nullable();
            $table->timestamp('approved_at')->nullable();
            
            // Attachment
            $table->string('attachment_path')->nullable();
            
            // Timestamps
            $table->timestamps();
            
            // Indexes
            $table->index(['user_id', 'status']);
            $table->index(['approver_id', 'status']);
            $table->index('start_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_requests');
    }
};

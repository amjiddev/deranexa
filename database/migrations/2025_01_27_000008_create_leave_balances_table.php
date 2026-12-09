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
        Schema::create('leave_balances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->onDelete('cascade');
            
            // Leave balances by type
            $table->integer('annual_balance')->default(0);
            $table->integer('annual_used')->default(0);
            $table->integer('annual_carried_over')->default(0);
            
            $table->integer('sick_balance')->default(0);
            $table->integer('sick_used')->default(0);
            
            $table->integer('personal_balance')->default(0);
            $table->integer('personal_used')->default(0);
            
            // Financial year
            $table->integer('year')->default(2025);
            
            // Timestamps
            $table->timestamps();
            
            // Indexes
            $table->index(['user_id', 'year']);
            $table->index('year');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_balances');
    }
};

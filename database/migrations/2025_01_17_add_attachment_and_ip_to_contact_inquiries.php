<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\QueryException;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('contact_inquiries', function (Blueprint $table) {
            // Add missing columns if they don't exist
            if (!Schema::hasColumn('contact_inquiries', 'attachment')) {
                $table->string('attachment')->nullable()->after('message');
            }
            if (!Schema::hasColumn('contact_inquiries', 'ip_address')) {
                $table->string('ip_address')->nullable()->after('attachment');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contact_inquiries', function (Blueprint $table) {
            if (Schema::hasColumn('contact_inquiries', 'attachment')) {
                $table->dropColumn('attachment');
            }
            if (Schema::hasColumn('contact_inquiries', 'ip_address')) {
                $table->dropColumn('ip_address');
            }
        });
    }
};

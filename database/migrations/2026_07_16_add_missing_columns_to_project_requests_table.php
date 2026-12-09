<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('project_requests', function (Blueprint $table) {
            // Add missing columns if they don't exist
            if (!Schema::hasColumn('project_requests', 'contact_person')) {
                $table->string('contact_person')->nullable()->after('name');
            }
            if (!Schema::hasColumn('project_requests', 'phone')) {
                $table->string('phone')->nullable()->after('email');
            }
            if (!Schema::hasColumn('project_requests', 'project_type')) {
                $table->string('project_type')->nullable()->after('project_description');
            }
            if (!Schema::hasColumn('project_requests', 'ip_address')) {
                $table->string('ip_address', 45)->nullable()->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('project_requests', function (Blueprint $table) {
            if (Schema::hasColumn('project_requests', 'contact_person')) {
                $table->dropColumn('contact_person');
            }
            if (Schema::hasColumn('project_requests', 'phone')) {
                $table->dropColumn('phone');
            }
            if (Schema::hasColumn('project_requests', 'project_type')) {
                $table->dropColumn('project_type');
            }
            if (Schema::hasColumn('project_requests', 'ip_address')) {
                $table->dropColumn('ip_address');
            }
        });
    }
};

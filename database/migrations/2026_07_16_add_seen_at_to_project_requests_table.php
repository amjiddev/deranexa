<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('project_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('project_requests', 'seen_at')) {
                $table->timestamp('seen_at')->nullable()->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('project_requests', function (Blueprint $table) {
            if (Schema::hasColumn('project_requests', 'seen_at')) {
                $table->dropColumn('seen_at');
            }
        });
    }
};

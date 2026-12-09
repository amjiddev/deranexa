<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations - Add critical date index if missing
     */
    public function up(): void
    {
        // Check if index exists
        $indexes = DB::select("SHOW INDEX FROM attendances WHERE Key_name = 'attendances_date_index'");
        
        if (empty($indexes)) {
            Schema::table('attendances', function (Blueprint $table) {
                $table->index('date', 'attendances_date_index');
            });
            echo "✅ Added date index to attendances table\n";
        } else {
            echo "ℹ️  Date index already exists\n";
        }
        
        // Also add composite index for user_id + date if missing
        $compositeIndexes = DB::select("SHOW INDEX FROM attendances WHERE Key_name = 'attendances_user_date_index'");
        
        if (empty($compositeIndexes)) {
            Schema::table('attendances', function (Blueprint $table) {
                $table->index(['user_id', 'date'], 'attendances_user_date_index');
            });
            echo "✅ Added user_id+date composite index\n";
        } else {
            echo "ℹ️  Composite index already exists\n";
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropIndex('attendances_date_index');
            $table->dropIndex('attendances_user_date_index');
        });
    }
};

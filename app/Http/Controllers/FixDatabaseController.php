<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class FixDatabaseController extends Controller
{
    public function fixProjectStatus(): JsonResponse
    {
        try {
            Log::info('Starting project request status fix via web endpoint');

            // Step 1: Modify ENUM to include ALL possible values (old + new)
            DB::statement("ALTER TABLE project_requests MODIFY COLUMN status ENUM('open', 'in_review', 'quoted', 'rejected', 'new', 'reviewing', 'accepted') NOT NULL DEFAULT 'open'");
            Log::info('Modified enum to include both old and new values');

            // Step 2: Update old status values to new ones
            DB::statement("UPDATE project_requests SET status = 'open' WHERE status = 'new'");
            DB::statement("UPDATE project_requests SET status = 'in_review' WHERE status = 'reviewing'");
            DB::statement("UPDATE project_requests SET status = 'quoted' WHERE status = 'accepted'");
            Log::info('Updated old status values to new ones');

            // Step 3: Remove old values from enum - keep only new ones
            DB::statement("ALTER TABLE project_requests MODIFY COLUMN status ENUM('open', 'in_review', 'quoted', 'rejected') NOT NULL DEFAULT 'open'");
            Log::info('Finalized enum with only new status values');

            return response()->json([
                'success' => true,
                'message' => 'Project request status enum fixed successfully!',
                'details' => [
                    'action' => 'Updated enum values to: open, in_review, quoted, rejected',
                    'mappings' => [
                        'new → open',
                        'reviewing → in_review',
                        'accepted → quoted'
                    ]
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Error fixing project status: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function checkProjectStatus(): JsonResponse
    {
        try {
            $columnInfo = DB::selectOne("SHOW COLUMNS FROM project_requests WHERE Field = 'status'");
            
            return response()->json([
                'success' => true,
                'column_type' => $columnInfo->Type ?? 'Not found',
                'null_allowed' => $columnInfo->Null ?? 'N/A',
                'default_value' => $columnInfo->Default ?? 'No default'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }
}

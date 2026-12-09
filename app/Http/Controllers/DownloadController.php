<?php

namespace App\Http\Controllers;

use App\Models\CaseStudy;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DownloadController extends Controller
{
    /**
     * Download case study file via API/AJAX.
     */
    public function downloadCaseStudy(CaseStudy $caseStudy): BinaryFileResponse|JsonResponse
    {
        // Check if case study is active
        if ($caseStudy->status !== 'active') {
            return response()->json(['error' => 'This case study is not available.'], 403);
        }

        // Check if file exists
        if (!$caseStudy->hasDownloadFile()) {
            return response()->json(['error' => 'Download file not found.'], 404);
        }

        // Get file path
        $filePath = $caseStudy->file_download;
        $fullPath = storage_path('app/public/' . $filePath);

        // Check if file exists on disk
        if (!file_exists($fullPath)) {
            return response()->json(['error' => 'File not found on server.'], 404);
        }

        // Record download with IP and User-Agent
        $download = $caseStudy->recordDownload(
            request()->ip(),
            request()->header('User-Agent')
        );
        
        // Increment download count
        $caseStudy->incrementDownloadCount();

        // Return file download
        return response()->download(
            $fullPath,
            $caseStudy->getDownloadFileName(),
            [
                'Content-Type' => 'application/pdf',
                'X-Download-ID' => $download->id,
            ]
        );
    }

    /**
     * Get download statistics via AJAX.
     */
    public function getDownloadStats(CaseStudy $caseStudy): JsonResponse
    {
        return response()->json([
            'total_downloads' => $caseStudy->download_count,
            'formatted_downloads' => $caseStudy->getFormattedDownloadCount(),
            'unique_downloads' => $caseStudy->getUniqueDownloadCount(),
            'recent_downloads' => $caseStudy->downloads()
                ->latest('downloaded_at')
                ->limit(10)
                ->get()
                ->map(function ($download) {
                    return [
                        'ip' => $download->ip_address,
                        'device' => $download->getDeviceType(),
                        'browser' => $download->getBrowserName(),
                        'date' => $download->downloaded_at->format('M d, Y H:i'),
                    ];
                }),
        ]);
    }
}

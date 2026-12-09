<?php

namespace App\Http\Controllers;

use App\Services\ImageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CKEditorController extends Controller
{
    /**
     * Handle CKEditor image uploads.
     */
    public function upload(Request $request): JsonResponse
    {
        $request->validate([
            'upload' => ['required', 'image', 'mimes:jpeg,png,gif,webp', 'max:5120'],
        ]);

        try {
            $imageService = new ImageService();
            $file = $request->file('upload');

            // Upload image to ckeditor folder
            $result = $imageService->upload(
                $file,
                'ckeditor',
                'medium',
                false
            );

            if (!$result['success']) {
                return response()->json([
                    'uploaded' => false,
                    'error' => [
                        'message' => $result['message'],
                    ],
                ], 400);
            }

            // Return success response with URL
            return response()->json([
                'uploaded' => true,
                'url' => $result['url'],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'uploaded' => false,
                'error' => [
                    'message' => 'Failed to upload image: ' . $e->getMessage(),
                ],
            ], 400);
        }
    }
}

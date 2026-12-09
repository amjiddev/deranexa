<?php

namespace App\Http\Controllers;

use App\Services\ImageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ImageUploadController extends Controller
{
    /**
     * Upload image with optional resizing.
     */
    public function upload(Request $request): JsonResponse
    {
        $request->validate([
            'image'  => ['required', 'image', 'mimes:jpeg,png,gif,webp', 'max:5120'],
            'folder' => ['required', 'string', 'regex:/^[a-zA-Z0-9\/_-]+$/'],
            'sizes'  => ['nullable', 'array'],
            'sizes.*' => ['string', 'in:thumbnail,medium,large,portfolio_gallery,blog_featured,hero_banner,service_icon,team_member,testimonial_avatar,brand_logo'],
        ]);

        try {
            $imageService = new ImageService();
            $file = $request->file('image');
            $folder = $request->input('folder');
            $sizes = $request->input('sizes', ['medium']);

            // Upload image
            $result = $imageService->upload($file, $folder, $sizes, false);

            if (!$result['success']) {
                return response()->json([
                    'success' => false,
                    'message' => $result['message'],
                ], 400);
            }

            return response()->json([
                'success' => true,
                'message' => 'Image uploaded successfully.',
                'path' => $result['path'],
                'paths' => $result['paths'],
                'url' => $result['url'],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to upload image: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete image and its variants.
     */
    public function delete(Request $request): JsonResponse
    {
        $request->validate([
            'path' => ['required', 'string'],
        ]);

        try {
            $imageService = new ImageService();
            $path = $request->input('path');

            // Validate path to prevent directory traversal
            if (strpos($path, '..') !== false || strpos($path, './') === 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid path.',
                ], 400);
            }

            $success = $imageService->delete($path, true);

            if (!$success) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to delete image.',
                ], 400);
            }

            return response()->json([
                'success' => true,
                'message' => 'Image deleted successfully.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete image: ' . $e->getMessage(),
            ], 500);
        }
    }
}

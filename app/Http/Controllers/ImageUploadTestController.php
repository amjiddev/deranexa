<?php

namespace App\Http\Controllers;

use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

/**
 * ImageUploadTestController
 * 
 * Development/Testing controller for testing image upload functionality
 * Remove or disable in production
 */
class ImageUploadTestController extends Controller
{
    /**
     * Show test page
     */
    public function index(): View
    {
        return view('image-upload-test');
    }

    /**
     * Test single image upload
     */
    public function testSingleUpload(Request $request): JsonResponse
    {
        $request->validate([
            'image' => ['required', 'image', 'mimes:jpeg,png,gif,webp', 'max:5120'],
        ]);

        try {
            $imageService = new ImageService();
            $result = $imageService->upload(
                $request->file('image'),
                'test',
                ['thumbnail', 'medium', 'large']
            );

            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Test multiple image upload
     */
    public function testMultipleUpload(Request $request): JsonResponse
    {
        $request->validate([
            'images.*' => ['required', 'image', 'mimes:jpeg,png,gif,webp', 'max:5120'],
        ]);

        try {
            $imageService = new ImageService();
            $results = $imageService->uploadMultiple(
                $request->file('images'),
                'test',
                ['thumbnail', 'medium']
            );

            return response()->json([
                'success' => true,
                'count' => count($results),
                'results' => $results,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Test image deletion
     */
    public function testDelete(Request $request): JsonResponse
    {
        $request->validate([
            'path' => ['required', 'string'],
        ]);

        try {
            $imageService = new ImageService();
            $success = $imageService->delete($request->input('path'), true);

            return response()->json([
                'success' => $success,
                'message' => $success ? 'Image deleted successfully' : 'Failed to delete image',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Test image resizing
     */
    public function testResize(Request $request): JsonResponse
    {
        $request->validate([
            'path' => ['required', 'string'],
            'width' => ['required', 'integer', 'min:100', 'max:2000'],
            'height' => ['required', 'integer', 'min:100', 'max:2000'],
            'mode' => ['required', 'in:resize,crop'],
        ]);

        try {
            $imageService = new ImageService();
            $result = $imageService->resize(
                $request->input('path'),
                $request->input('width'),
                $request->input('height'),
                $request->input('mode')
            );

            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Test image validation
     */
    public function testValidate(Request $request): JsonResponse
    {
        $request->validate([
            'image' => ['required', 'file'],
        ]);

        try {
            $imageService = new ImageService();
            $result = $imageService->validate($request->file('image'));

            return response()->json([
                'valid' => $result['valid'],
                'message' => $result['message'],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get all image sizes
     */
    public function getSizes(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'sizes' => ImageService::getAllSizes(),
        ]);
    }

    /**
     * Get images in folder
     */
    public function getImages(Request $request): JsonResponse
    {
        $request->validate([
            'folder' => ['required', 'string'],
        ]);

        try {
            $imageService = new ImageService();
            $images = $imageService->getImagesInFolder($request->input('folder'));

            return response()->json([
                'success' => true,
                'folder' => $request->input('folder'),
                'count' => count($images),
                'images' => $images,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}

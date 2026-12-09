<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageService
{
    /**
     * Image size presets for different use cases.
     */
    const SIZES = [
        'thumbnail'        => ['width' => 300, 'height' => 300, 'mode' => 'crop'],
        'medium'           => ['width' => 600, 'height' => 400, 'mode' => 'resize'],
        'large'            => ['width' => 1200, 'height' => 800, 'mode' => 'resize'],
        'portfolio_gallery' => ['width' => 800, 'height' => 600, 'mode' => 'resize'],
        'blog_featured'    => ['width' => 1200, 'height' => 630, 'mode' => 'resize'],
        'hero_banner'      => ['width' => 1920, 'height' => 1080, 'mode' => 'resize'],
        'service_icon'     => ['width' => 300, 'height' => 300, 'mode' => 'crop'],
        'team_member'      => ['width' => 400, 'height' => 500, 'mode' => 'resize'],
        'testimonial_avatar' => ['width' => 120, 'height' => 120, 'mode' => 'crop'],
        'brand_logo'       => ['width' => 300, 'height' => 150, 'mode' => 'resize'],
    ];

    /**
     * Allowed MIME types for image uploads.
     */
    const ALLOWED_MIMES = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml'];

    /**
     * Allowed file extensions.
     */
    const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];

    /**
     * Default maximum file size in KB.
     */
    const MAX_SIZE_KB = 5120;

    /**
     * Storage disk to use.
     */
    const DISK = 'public';

    /**
     * Validate image file before upload.
     */
    public function validate(UploadedFile $file, int $maxSizeKb = self::MAX_SIZE_KB): array
    {
        // Check MIME type
        $mimeType = $file->getMimeType();
        if (!in_array($mimeType, self::ALLOWED_MIMES)) {
            return [
                'valid' => false,
                'message' => "Invalid file type. Allowed types: " . implode(', ', self::ALLOWED_MIMES)
            ];
        }

        // Check extension
        $extension = strtolower($file->getClientOriginalExtension());
        if (!in_array($extension, self::ALLOWED_EXTENSIONS)) {
            return [
                'valid' => false,
                'message' => "Invalid file extension. Allowed: " . implode(', ', self::ALLOWED_EXTENSIONS)
            ];
        }

        // Check file size
        $fileSizeKb = $file->getSize() / 1024;
        if ($fileSizeKb > $maxSizeKb) {
            return [
                'valid' => false,
                'message' => "File size exceeds limit. Max: {$maxSizeKb}KB, Provided: " . round($fileSizeKb, 2) . "KB"
            ];
        }

        return [
            'valid' => true,
            'message' => 'File is valid'
        ];
    }

    /**
     * Upload a single image file (original only, no resizing).
     */
    public function upload(
        UploadedFile $file,
        string $folder,
        $sizes = 'medium',
        bool $generateThumbnail = true
    ): array
    {
        // Validate file
        $validation = $this->validate($file);
        if (!$validation['valid']) {
            return [
                'success' => false,
                'message' => $validation['message'],
                'path' => null,
                'paths' => [],
                'url' => null
            ];
        }

        try {
            // Generate unique filename
            $filename = Str::random(32) . '.' . strtolower($file->getClientOriginalExtension());
            
            // Store original file
            $path = Storage::disk(self::DISK)->putFileAs(
                $folder,
                $file,
                $filename
            );

            return [
                'success' => true,
                'message' => 'Image uploaded successfully.',
                'path' => $path,
                'paths' => [$filename => $path],
                'url' => Storage::disk(self::DISK)->url($path)
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Failed to upload image: ' . $e->getMessage(),
                'path' => null,
                'paths' => [],
                'url' => null
            ];
        }
    }

    /**
     * Upload multiple image files.
     */
    public function uploadMultiple(
        array $files,
        string $folder,
        $sizes = 'medium'
    ): array
    {
        $results = [];
        foreach ($files as $file) {
            if ($file instanceof UploadedFile) {
                $results[] = $this->upload($file, $folder, $sizes);
            }
        }
        return $results;
    }

    /**
     * Resize an existing image.
     */
    public function resize(
        string $imagePath,
        string $sizePreset,
        ?string $outputPath = null
    ): ?string
    {
        // Not implemented for now
        return null;
    }

    /**
     * Crop an image.
     */
    public function crop(
        string $imagePath,
        int $width,
        int $height,
        int $x = 0,
        int $y = 0,
        ?string $outputPath = null
    ): ?string
    {
        // Not implemented for now
        return null;
    }

    /**
     * Delete an image file and optionally its variants.
     */
    public function delete(string $path, bool $deleteAllVariants = true): bool
    {
        try {
            if (Storage::disk(self::DISK)->exists($path)) {
                Storage::disk(self::DISK)->delete($path);
            }

            if ($deleteAllVariants) {
                $folder = dirname($path);
                $filename = pathinfo($path, PATHINFO_FILENAME);
                $ext = pathinfo($path, PATHINFO_EXTENSION);

                // Delete all size variants
                foreach (array_keys(self::SIZES) as $size) {
                    $variantPath = $folder . '/' . $filename . '-' . $size . '.' . $ext;
                    if (Storage::disk(self::DISK)->exists($variantPath)) {
                        Storage::disk(self::DISK)->delete($variantPath);
                    }
                }
            }

            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Delete all images in a folder.
     */
    public function deleteFolder(string $folder): bool
    {
        try {
            if (Storage::disk(self::DISK)->exists($folder)) {
                Storage::disk(self::DISK)->deleteDirectory($folder);
            }
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Get all images in a folder.
     */
    public function getImagesInFolder(string $folder): array
    {
        try {
            if (!Storage::disk(self::DISK)->exists($folder)) {
                return [];
            }

            $files = Storage::disk(self::DISK)->files($folder);
            $images = [];

            foreach ($files as $file) {
                $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                if (in_array($ext, self::ALLOWED_EXTENSIONS)) {
                    $images[] = $file;
                }
            }

            return $images;
        } catch (\Exception $e) {
            return [];
        }
    }

    /**
     * Get URL for an image.
     */
    public function url(string $path): string
    {
        return Storage::disk(self::DISK)->url($path);
    }

    /**
     * Get size configuration.
     */
    public static function getSize(string $preset): ?array
    {
        return self::SIZES[$preset] ?? null;
    }

    /**
     * Get all size presets.
     */
    public static function getAllSizes(): array
    {
        return self::SIZES;
    }
}

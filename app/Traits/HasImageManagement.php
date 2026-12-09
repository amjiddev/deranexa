<?php

namespace App\Traits;

use App\Services\ImageService;

/**
 * Trait HasImageManagement
 * 
 * Provides convenient image management methods for models.
 * Include this trait in any model that handles images.
 * 
 * Usage:
 *   use HasImageManagement;
 *   
 *   // In model:
 *   $this->deleteImage('thumbnail');
 *   $this->getImageUrl('thumbnail');
 */
trait HasImageManagement
{
    /**
     * Get an instance of ImageService
     */
    protected function imageService(): ImageService
    {
        return new ImageService();
    }

    /**
     * Delete image(s) for this model
     * 
     * @param string|array $columns Column name(s) to delete
     * @param bool $deleteVariants Delete all size variants
     * @return bool
     */
    public function deleteImage($columns = 'image', bool $deleteVariants = true): bool
    {
        $columns = (array) $columns;
        $imageService = $this->imageService();
        $allDeleted = true;

        foreach ($columns as $column) {
            if (!empty($this->{$column})) {
                if (!$imageService->delete($this->{$column}, $deleteVariants)) {
                    $allDeleted = false;
                }
            }
        }

        return $allDeleted;
    }

    /**
     * Delete gallery images for this model
     * 
     * @param string $column Column name containing gallery images
     * @param bool $deleteVariants Delete all size variants
     * @return bool
     */
    public function deleteGalleryImages(string $column = 'gallery_images', bool $deleteVariants = true): bool
    {
        $images = $this->{$column};
        
        if (empty($images)) {
            return true;
        }

        $imageService = $this->imageService();
        $images = is_array($images) ? $images : json_decode($images, true);
        $allDeleted = true;

        foreach ($images as $image) {
            if (!$imageService->delete($image, $deleteVariants)) {
                $allDeleted = false;
            }
        }

        return $allDeleted;
    }

    /**
     * Get URL for an image
     * 
     * @param string $column Column name
     * @return string|null
     */
    public function getImageUrl(string $column = 'image'): ?string
    {
        if (empty($this->{$column})) {
            return null;
        }

        return $this->imageService()->url($this->{$column});
    }

    /**
     * Get URLs for all gallery images
     * 
     * @param string $column Column name
     * @return array
     */
    public function getGalleryUrls(string $column = 'gallery_images'): array
    {
        $images = $this->{$column};
        
        if (empty($images)) {
            return [];
        }

        $imageService = $this->imageService();
        $images = is_array($images) ? $images : json_decode($images, true);

        return array_map(function ($image) use ($imageService) {
            return $imageService->url($image);
        }, $images);
    }

    /**
     * Check if image exists
     * 
     * @param string $column Column name
     * @return bool
     */
    public function hasImage(string $column = 'image'): bool
    {
        return !empty($this->{$column});
    }

    /**
     * Get image with fallback
     * 
     * @param string $column Column name
     * @param string $fallback Fallback image URL
     * @return string
     */
    public function imageUrl(string $column = 'image', string $fallback = ''): string
    {
        return $this->getImageUrl($column) ?? $fallback;
    }

    /**
     * Resize image on demand
     * 
     * @param string $column Column name
     * @param int $width Target width
     * @param int $height Target height
     * @param string $mode 'resize' or 'crop'
     * @return string|null URL of resized image
     */
    public function resizeImage(string $column, int $width, int $height, string $mode = 'resize'): ?string
    {
        if (empty($this->{$column})) {
            return null;
        }

        $imageService = $this->imageService();
        $result = $imageService->resize($this->{$column}, $width, $height, $mode);

        return $result['success'] ? $result['url'] : null;
    }

    /**
     * Get multiple size URLs for an image
     * 
     * @param string $column Column name
     * @param array $sizes Size preset names
     * @return array Array of size => url pairs
     */
    public function getImageSizes(string $column = 'image', array $sizes = []): array
    {
        if (empty($this->{$column}) || empty($sizes)) {
            return [];
        }

        $imageService = $this->imageService();
        $basePath = $this->{$column};
        $folder = dirname($basePath);
        $filename = basename($basePath);
        $nameWithoutExt = pathinfo($filename, PATHINFO_FILENAME);
        $ext = pathinfo($filename, PATHINFO_EXTENSION);

        $result = [];
        
        foreach ($sizes as $size) {
            $sizedPath = $folder . '/' . $nameWithoutExt . '-' . $size . '.' . $ext;
            $result[$size] = $imageService->url($sizedPath);
        }

        return $result;
    }

    /**
     * Scopé: Filter by image existence
     */
    public function scopeWithImages($query, string $column = 'image')
    {
        return $query->whereNotNull($column)->where($column, '!=', '');
    }

    /**
     * Scope: Filter by missing images
     */
    public function scopeWithoutImages($query, string $column = 'image')
    {
        return $query->whereNull($column)->orWhere($column, '=', '');
    }
}

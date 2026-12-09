<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;

/**
 * Job: Process Image Upload
 * 
 * This job handles image processing tasks like:
 * - Thumbnail generation
 * - Multiple size variants
 * - WebP conversion
 * - Image optimization
 * 
 * Queue: images
 * Timeout: 120 seconds (for large images)
 * Retries: 2 times
 */
class ProcessImageUpload implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 2;
    public $backoff = 30;
    public $timeout = 120;

    /**
     * Create a new job instance.
     *
     * @param string $imagePath Original image path in storage
     * @param string $folder Folder context (blogs, portfolio, etc.)
     * @param array $sizes Array of size configurations to generate
     */
    public function __construct(
        public string $imagePath,
        public string $folder,
        public array $sizes = []
    ) {
        $this->onQueue('images');
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            \Log::info('Processing image upload', [
                'path' => $this->imagePath,
                'folder' => $this->folder,
                'sizes' => array_keys($this->sizes),
            ]);

            $disk = 'public';

            if (!Storage::disk($disk)->exists($this->imagePath)) {
                \Log::warning('Image file not found for processing', [
                    'path' => $this->imagePath,
                ]);
                return;
            }

            $fullPath = Storage::disk($disk)->path($this->imagePath);
            $pathInfo = pathinfo($this->imagePath);
            $directory = $pathInfo['dirname'];
            $filename = $pathInfo['filename'];
            $extension = $pathInfo['extension'];

            // Generate each size variant
            foreach ($this->sizes as $sizeName => $config) {
                $this->generateSizeVariant(
                    $fullPath,
                    $directory,
                    $filename,
                    $extension,
                    $sizeName,
                    $config
                );
            }

            // Generate WebP version of original
            $this->generateWebP($fullPath, $directory, $filename);

            \Log::info('✓ Image processing completed', [
                'path' => $this->imagePath,
                'variants_generated' => count($this->sizes) + 1,
            ]);
        } catch (\Exception $e) {
            \Log::error('✗ Image processing failed', [
                'path' => $this->imagePath,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Generate a size variant of the image.
     */
    protected function generateSizeVariant(
        string $sourcePath,
        string $directory,
        string $filename,
        string $extension,
        string $sizeName,
        array $config
    ): void {
        try {
            $img = Image::read($sourcePath);

            $width = $config['width'] ?? 800;
            $height = $config['height'] ?? 600;
            $mode = $config['mode'] ?? 'resize';

            if ($mode === 'crop') {
                $img->cover($width, $height);
            } else {
                $img->scale($width, $height);
            }

            // Apply quality optimization
            $outputPath = "{$directory}/{$filename}-{$sizeName}.{$extension}";
            $fullOutputPath = Storage::disk('public')->path($outputPath);

            // Save with optimization
            $img->save($fullOutputPath, quality: 85);

            \Log::debug("Generated size variant: {$sizeName}", [
                'output' => $outputPath,
                'dimensions' => "{$width}x{$height}",
            ]);
        } catch (\Exception $e) {
            \Log::warning("Failed to generate size variant: {$sizeName}", [
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Generate WebP version.
     */
    protected function generateWebP(string $sourcePath, string $directory, string $filename): void
    {
        try {
            $img = Image::read($sourcePath);
            
            $webpPath = "{$directory}/{$filename}.webp";
            $fullWebpPath = Storage::disk('public')->path($webpPath);

            $img->toWebp(quality: 85)->save($fullWebpPath);

            \Log::debug('Generated WebP version', [
                'output' => $webpPath,
            ]);
        } catch (\Exception $e) {
            \Log::warning('Failed to generate WebP version', [
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        \Log::error('✗ Image processing job failed permanently', [
            'path' => $this->imagePath,
            'error' => $exception->getMessage(),
        ]);
    }
}

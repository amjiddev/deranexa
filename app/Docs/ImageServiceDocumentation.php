<?php

/**
 * ImageService Documentation
 * 
 * Complete guide to using the ImageService class for image upload, processing, and management.
 * 
 * ============================================================================
 * TABLE OF CONTENTS
 * ============================================================================
 * 1. Installation & Setup
 * 2. Basic Usage
 * 3. API Reference
 * 4. Image Size Presets
 * 5. Frontend Components
 * 6. JavaScript Utilities
 * 7. Examples
 * 8. Best Practices
 * 
 * ============================================================================
 * 1. INSTALLATION & SETUP
 * ============================================================================
 * 
 * The ImageService is automatically available in the application. No additional
 * installation is required beyond the Laravel framework itself.
 * 
 * Note: The service uses Intervention Image library. Install via:
 *   composer require intervention/image
 * 
 * Configuration file: config/image.php
 * - Customize image sizes, storage paths, and validation rules
 * 
 * ============================================================================
 * 2. BASIC USAGE
 * ============================================================================
 * 
 * Single Image Upload:
 * ---------------------
 * use App\Services\ImageService;
 * 
 * $imageService = new ImageService();
 * $result = $imageService->upload(
 *     $request->file('image'),
 *     'blogs',  // folder
 *     ['thumbnail', 'blog_featured'],  // sizes to generate
 *     false  // generate thumbnail
 * );
 * 
 * if ($result['success']) {
 *     $path = $result['path'];  // Path to original image
 *     $url = $result['url'];    // Full URL
 *     $paths = $result['paths']; // All generated sizes
 * }
 * 
 * Multiple Images Upload:
 * -----------------------
 * $results = $imageService->uploadMultiple(
 *     $request->file('gallery_files'),
 *     'portfolio/gallery',
 *     ['portfolio_gallery', 'medium']
 * );
 * 
 * Delete Image:
 * ---------------
 * $imageService->delete($path, true);  // true deletes all size variants
 * 
 * ============================================================================
 * 3. API REFERENCE
 * ============================================================================
 * 
 * upload(UploadedFile $file, string $folder, $sizes, bool $generateThumbnail)
 *   Uploads and processes a single image
 *   Returns: ['success' => bool, 'path' => string, 'paths' => array, 'url' => string]
 * 
 * uploadMultiple(array $files, string $folder, $sizes)
 *   Uploads multiple images
 *   Returns: array of results
 * 
 * validate(UploadedFile $file, int $maxSizeKb, array $allowedMimes)
 *   Validates an image file before upload
 *   Returns: ['valid' => bool, 'message' => string]
 * 
 * resize(string $path, int $width, int $height, string $mode)
 *   Resizes an existing image (mode: 'resize' or 'crop')
 *   Returns: ['success' => bool, 'path' => string, 'url' => string]
 * 
 * crop(string $path, int $width, int $height, int $x, int $y)
 *   Crops an existing image
 *   Returns: ['success' => bool, 'path' => string, 'url' => string]
 * 
 * delete(string $path, bool $deleteAllVariants)
 *   Deletes an image and optionally all its size variants
 *   Returns: bool
 * 
 * deleteFolder(string $folder)
 *   Deletes all images in a folder
 *   Returns: bool
 * 
 * getImagesInFolder(string $folder)
 *   Gets all image paths in a folder
 *   Returns: array of paths
 * 
 * url(string $path)
 *   Gets the full URL for an image
 *   Returns: string
 * 
 * getSize(string $preset)
 *   Gets configuration for a size preset
 *   Returns: array or null
 * 
 * getAllSizes()
 *   Gets all available size presets
 *   Returns: array
 * 
 * ============================================================================
 * 4. IMAGE SIZE PRESETS
 * ============================================================================
 * 
 * Available presets defined in config/image.php:
 * 
 * thumbnail (300x300, crop):
 *   Use for: User avatars, small gallery previews
 * 
 * medium (600x400, resize):
 *   Use for: Default image size, blog cards
 * 
 * large (1200x800, resize):
 *   Use for: Featured images, large galleries
 * 
 * portfolio_gallery (800x600, resize):
 *   Use for: Portfolio gallery images
 * 
 * blog_featured (1200x630, resize):
 *   Use for: Blog featured images, social sharing
 * 
 * hero_banner (1920x1080, resize):
 *   Use for: Hero section, full-width banners
 * 
 * service_icon (300x300, crop):
 *   Use for: Service icons, square images
 * 
 * team_member (400x500, resize):
 *   Use for: Team member photos
 * 
 * testimonial_avatar (120x120, crop):
 *   Use for: Testimonial author avatars
 * 
 * brand_logo (300x150, resize):
 *   Use for: Brand/partner logos
 * 
 * ============================================================================
 * 5. FRONTEND COMPONENTS
 * ============================================================================
 * 
 * Image Uploader Component:
 * -------------------------
 * <x-image-uploader
 *     name="thumbnail"
 *     label="Thumbnail Image"
 *     folder="blogs"
 *     sizes="['thumbnail', 'blog_featured']"
 *     preview="{{ $blog->thumbnail_url ?? null }}"
 *     hint="JPG, PNG, WebP up to 5MB"
 *     required
 * />
 * 
 * Gallery Uploader Component:
 * ----------------------------
 * <x-gallery-uploader
 *     name="gallery_files"
 *     label="Gallery Images"
 *     folder="portfolio/gallery"
 *     sizes="['portfolio_gallery', 'medium']"
 *     :images="$portfolio->gallery_images"
 *     maxImages="10"
 * />
 * 
 * Image Cropper Component:
 * -------------------------
 * <x-image-cropper
 *     imageUrl="{{ asset('storage/' . $image->path) }}"
 *     imagePath="{{ $image->path }}"
 *     aspectRatio="16/9"
 *     modalId="imageCropperModal"
 * />
 * 
 * ============================================================================
 * 6. JAVASCRIPT UTILITIES
 * ============================================================================
 * 
 * All JavaScript utilities are in public/js/image-uploader.js
 * 
 * ImageUploader Class:
 * --------------------
 * const uploader = new ImageUploader({
 *     folder: 'blogs',
 *     sizes: ['thumbnail', 'blog_featured'],
 *     maxSize: 5120,  // KB
 *     onUploadStart: (file) => console.log('Starting upload'),
 *     onUploadSuccess: (data) => console.log('Upload complete', data),
 *     onUploadError: (error) => console.error('Upload failed', error)
 * });
 * 
 * uploader.uploadFile(file);
 * uploader.uploadMultiple([file1, file2]);
 * uploader.deleteImage(path);
 * 
 * DropzoneImageUploader Class:
 * ----------------------------
 * const dropzone = new DropzoneImageUploader(element, options);
 * 
 * ImageGalleryManager Class:
 * ---------------------------
 * const gallery = new ImageGalleryManager(element, options);
 * gallery.addImage(imageData);
 * gallery.removeImage(index);
 * gallery.reorderImages(newOrder);
 * 
 * ============================================================================
 * 7. EXAMPLES
 * ============================================================================
 * 
 * Example 1: Basic Blog Image Upload in Controller
 * -------------------------------------------------
 * public function store(Request $request)
 * {
 *     $validated = $request->validate([
 *         'title' => 'required|string',
 *         'content' => 'required|string',
 *         'thumbnail' => 'required|image|mimes:jpeg,png,webp|max:5120'
 *     ]);
 * 
 *     $imageService = new ImageService();
 *     $result = $imageService->upload(
 *         $request->file('thumbnail'),
 *         'blogs',
 *         ['thumbnail', 'blog_featured']
 *     );
 * 
 *     if ($result['success']) {
 *         $validated['thumbnail'] = $result['path'];
 *         Blog::create($validated);
 *         return redirect()->back()->with('success', 'Blog created');
 *     }
 * 
 *     return redirect()->back()->withErrors(['thumbnail' => $result['message']]);
 * }
 * 
 * Example 2: Portfolio with Gallery in View
 * ------------------------------------------
 * <x-gallery-uploader
 *     name="gallery_files"
 *     folder="portfolio/gallery"
 *     sizes="['portfolio_gallery', 'medium']"
 *     :images="$portfolio->getGalleryImages()"
 *     maxImages="10"
 * />
 * 
 * Example 3: Frontend Image Display with Multiple Sizes
 * -------------------------------------------------------
 * @php
 *     $imageUrl = image_url($blog->thumbnail);
 *     $imageSize = image_size('blog_featured');
 * @endphp
 * 
 * <img src="{{ $imageUrl }}" 
 *      alt="{{ $blog->title }}"
 *      width="{{ $imageSize['width'] }}"
 *      height="{{ $imageSize['height'] }}">
 * 
 * Example 4: JavaScript File Upload in Frontend
 * -----------------------------------------------
 * const uploader = new ImageUploader({
 *     folder: 'blogs',
 *     sizes: ['thumbnail', 'blog_featured'],
 *     onUploadSuccess: (data) => {
 *         document.getElementById('imageInput').value = data.path;
 *         document.getElementById('imagePreview').src = data.url;
 *     }
 * });
 * 
 * document.getElementById('uploadBtn').addEventListener('click', () => {
 *     const file = document.getElementById('fileInput').files[0];
 *     uploader.uploadFile(file);
 * });
 * 
 * ============================================================================
 * 8. BEST PRACTICES
 * ============================================================================
 * 
 * 1. Always Validate Images
 *    - Use ImageService::validate() before processing
 *    - Set appropriate max file size limits
 *    - Only allow necessary MIME types
 * 
 * 2. Use Appropriate Size Presets
 *    - Don't use 'large' for thumbnails
 *    - Use 'hero_banner' for full-width images
 *    - Combine multiple sizes for responsive images
 * 
 * 3. Handle Upload Failures Gracefully
 *    - Always check $result['success'] before using the image
 *    - Display user-friendly error messages
 *    - Log upload errors for debugging
 * 
 * 4. Delete Old Images When Updating
 *    - Always delete the old image before uploading new one
 *    - Use deleteAllVariants=true to clean up all sizes
 * 
 * 5. Use Blade Components for Forms
 *    - Prefer <x-image-uploader> over custom HTML
 *    - Use <x-gallery-uploader> for multiple images
 *    - Keeps code DRY and consistent
 * 
 * 6. Optimize Image Storage
 *    - Use appropriate image sizes for different contexts
 *    - Don't store oversized images
 *    - Clean up orphaned images periodically
 * 
 * 7. Performance Considerations
 *    - Generate multiple sizes upfront rather than on-demand
 *    - Use CDN for image delivery if available
 *    - Compress images appropriately (80% JPEG quality is good)
 * 
 * 8. Security
 *    - Validate file types by MIME type, not just extension
 *    - Store uploads outside webroot when possible
 *    - Use storage disk for access control
 *    - Sanitize image paths to prevent directory traversal
 * 
 * ============================================================================
 * STORAGE FOLDER STRUCTURE
 * ============================================================================
 * 
 * storage/app/public/
 * ├── blogs/
 * │   ├── [filename-original].jpg
 * │   ├── [filename-thumbnail].jpg
 * │   └── [filename-blog_featured].jpg
 * ├── portfolio/
 * │   ├── thumbnails/
 * │   │   ├── [filename-original].jpg
 * │   │   ├── [filename-thumbnail].jpg
 * │   │   └── [filename-portfolio_gallery].jpg
 * │   └── gallery/
 * │       ├── [filename-original].jpg
 * │       ├── [filename-medium].jpg
 * │       └── [filename-portfolio_gallery].jpg
 * ├── services/
 * ├── team/
 * ├── testimonials/
 * ├── brands/
 * ├── case-studies/
 * ├── settings/
 * └── ckeditor/
 * 
 * ============================================================================
 * API ENDPOINTS
 * ============================================================================
 * 
 * POST /api/images/upload
 *   Upload a single image
 *   Parameters:
 *     - image (file, required)
 *     - folder (string, required)
 *     - sizes (array, optional)
 *   Response: { success, path, paths, url, message }
 * 
 * DELETE /api/images/{path}
 *   Delete an image
 *   Response: { success, message }
 * 
 * POST /upload-ckeditor
 *   Upload image for CKEditor integration
 *   Response: { uploaded, url, error }
 * 
 * ============================================================================
 */

class ImageServiceDocumentation
{
    // This file serves as documentation for the ImageService
    // Refer to app/Services/ImageService.php for implementation
}

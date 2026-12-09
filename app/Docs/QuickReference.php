<?php

/**
 * IMAGE SERVICE - QUICK REFERENCE GUIDE
 * 
 * Fast lookup guide for common ImageService operations
 * 
 * ============================================================================
 * INSTALLATION
 * ============================================================================
 * 
 * composer require intervention/image
 * php artisan storage:link
 * 
 * ============================================================================
 * UPLOAD IMAGE IN CONTROLLER
 * ============================================================================
 * 
 * use App\Services\ImageService;
 * 
 * $imageService = new ImageService();
 * $result = $imageService->upload(
 *     $request->file('image'),
 *     'blogs',  // folder
 *     ['thumbnail', 'blog_featured']  // sizes
 * );
 * 
 * if ($result['success']) {
 *     $model->image = $result['path'];
 * }
 * 
 * ============================================================================
 * UPLOAD MULTIPLE IMAGES
 * ============================================================================
 * 
 * $results = $imageService->uploadMultiple(
 *     $request->file('gallery'),
 *     'portfolio/gallery',
 *     ['portfolio_gallery', 'medium']
 * );
 * 
 * $paths = array_column($results, 'path');
 * $model->gallery_images = $paths;
 * 
 * ============================================================================
 * IN BLADE TEMPLATE
 * ============================================================================
 * 
 * Single Image Uploader:
 * <x-image-uploader
 *     name="image"
 *     label="Upload Image"
 *     folder="blogs"
 *     sizes="['thumbnail', 'blog_featured']"
 *     required
 * />
 * 
 * Gallery Uploader:
 * <x-gallery-uploader
 *     name="gallery"
 *     folder="portfolio/gallery"
 *     sizes="['portfolio_gallery', 'medium']"
 *     :images="$portfolio->gallery_images"
 *     maxImages="10"
 * />
 * 
 * Image Cropper:
 * <x-image-cropper
 *     imageUrl="{{ asset('storage/' . $image->path) }}"
 *     aspectRatio="16/9"
 *     modalId="cropModal"
 * />
 * 
 * ============================================================================
 * DELETE IMAGE
 * ============================================================================
 * 
 * $imageService->delete($path, true);  // true = delete all variants
 * 
 * In Model (using trait):
 * $blog->deleteImage('thumbnail');
 * 
 * ============================================================================
 * GET IMAGE URL
 * ============================================================================
 * 
 * // Using helper function
 * $url = image_url($blog->thumbnail);
 * 
 * // Using service
 * $url = $imageService->url($blog->thumbnail);
 * 
 * // In model (using trait)
 * $url = $blog->getImageUrl('thumbnail');
 * 
 * ============================================================================
 * IMAGE SIZES
 * ============================================================================
 * 
 * thumbnail (300x300, crop)
 * medium (600x400, resize)
 * large (1200x800, resize)
 * portfolio_gallery (800x600, resize)
 * blog_featured (1200x630, resize)
 * hero_banner (1920x1080, resize)
 * service_icon (300x300, crop)
 * team_member (400x500, resize)
 * testimonial_avatar (120x120, crop)
 * brand_logo (300x150, resize)
 * 
 * ============================================================================
 * JAVASCRIPT UPLOAD
 * ============================================================================
 * 
 * const uploader = new ImageUploader({
 *     folder: 'blogs',
 *     sizes: ['thumbnail', 'blog_featured'],
 *     onUploadSuccess: (data) => {
 *         console.log('URL:', data.url);
 *     }
 * });
 * 
 * uploader.uploadFile(fileObject);
 * 
 * ============================================================================
 * COMMON FOLDER PATHS
 * ============================================================================
 * 
 * blogs
 * portfolio/thumbnails
 * portfolio/gallery
 * services
 * team
 * testimonials
 * brands
 * case-studies
 * settings
 * ckeditor
 * 
 * ============================================================================
 * IN MODEL
 * ============================================================================
 * 
 * use App\Traits\HasImageManagement;
 * 
 * class Blog extends Model
 * {
 *     use HasImageManagement;
 * }
 * 
 * // Now you can use:
 * $blog->deleteImage('thumbnail');
 * $blog->getImageUrl('thumbnail');
 * $blog->deleteGalleryImages('gallery');
 * $blog->resizeImage('thumbnail', 600, 400);
 * 
 * ============================================================================
 * API ENDPOINTS
 * ============================================================================
 * 
 * POST /api/images/upload
 *   Parameters: image (file), folder (string), sizes (array)
 *   Response: { success, path, url, paths }
 * 
 * DELETE /api/images/{path}
 *   Parameters: path (string)
 *   Response: { success, message }
 * 
 * POST /upload-ckeditor
 *   For CKEditor integration
 *   Response: { uploaded, url, error }
 * 
 * ============================================================================
 * VALIDATION
 * ============================================================================
 * 
 * $request->validate([
 *     'image' => 'required|image|mimes:jpeg,png,webp,gif|max:5120'
 * ]);
 * 
 * Or use ImageService::validate():
 * $validation = $imageService->validate($file);
 * if (!$validation['valid']) {
 *     return back()->withErrors(['image' => $validation['message']]);
 * }
 * 
 * ============================================================================
 * TESTING
 * ============================================================================
 * 
 * Development-only testing page at /dev/images
 * (Only visible when APP_DEBUG=true)
 * 
 * Tests:
 * 1. Single image upload
 * 2. Multiple image upload
 * 3. Image validation
 * 4. Image resizing
 * 5. Image deletion
 * 6. View available sizes
 * 7. List images in folder
 * 
 * ============================================================================
 * COMMON PATTERNS
 * ============================================================================
 * 
 * Pattern 1: Update with new image, delete old one
 * -------
 * if ($request->hasFile('image')) {
 *     if ($model->image) {
 *         $imageService->delete($model->image, true);
 *     }
 *     $result = $imageService->upload(...);
 *     $model->image = $result['path'];
 * }
 * 
 * Pattern 2: Get multiple sizes in view
 * -------
 * @php
 *     $sizes = $blog->getImageSizes('thumbnail', ['small', 'medium', 'large']);
 * @endphp
 * 
 * Pattern 3: Responsive images
 * -------
 * <img src="{{ image_url($blog->thumbnail) }}"
 *      srcset="
 *          {{ image_url($blog->thumbnail) }} 300w,
 *          {{ image_url($blog->featured) }} 600w
 *      "
 *      sizes="(max-width: 600px) 100vw, 50vw"
 *      alt="{{ $blog->title }}">
 * 
 * Pattern 4: Gallery with delete
 * -------
 * @foreach($portfolio->getGalleryImages() as $image)
 *     <div class="gallery-item">
 *         <img src="{{ image_url($image) }}" alt="Gallery">
 *         <button onclick="deleteImage('{{ $image }}')">Delete</button>
 *     </div>
 * @endforeach
 * 
 * ============================================================================
 * TROUBLESHOOTING
 * ============================================================================
 * 
 * Q: "Class not found: Intervention\Image\ImageManager"
 * A: Run: composer require intervention/image
 * 
 * Q: "Storage symlink not found"
 * A: Run: php artisan storage:link
 * 
 * Q: "Permission denied" on upload
 * A: Fix permissions: chmod -R 755 storage/app/public
 * 
 * Q: Images not displaying
 * A: Check storage symlink exists, verify file paths in database
 * 
 * Q: Upload too slow
 * A: Use smaller image sizes, upgrade server resources
 * 
 * Q: Disk space issues
 * A: Clean up old images, implement retention policy
 * 
 * ============================================================================
 * HELPER FUNCTIONS
 * ============================================================================
 * 
 * image_url($path)
 *   Get full URL for image path
 *   
 * image_size($preset)
 *   Get configuration for size preset
 *   
 * get_image_sizes()
 *   Get all available size presets
 *   
 * image_placeholder($width, $height, $text)
 *   Get placeholder image URL
 * 
 * ============================================================================
 * CONFIGURATION
 * ============================================================================
 * 
 * Edit config/image.php to:
 * - Change image sizes
 * - Adjust quality settings
 * - Set max upload size
 * - Configure storage paths
 * - Change driver (gd/imagick)
 * 
 * ============================================================================
 * PERFORMANCE TIPS
 * ============================================================================
 * 
 * 1. Use appropriate size presets
 * 2. Cache image URLs
 * 3. Use CDN for delivery
 * 4. Compress images appropriately
 * 5. Lazy load images in HTML
 * 6. Use responsive images (srcset)
 * 7. Queue large image processing jobs
 * 8. Monitor disk space
 * 
 * ============================================================================
 */

class QuickReference
{
    // Quick reference guide - see above for common operations
}

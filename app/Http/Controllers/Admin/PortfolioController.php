<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\PortfolioDataTable;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Portfolio;
use App\Services\ImageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(PortfolioDataTable $dt): View|JsonResponse
    {
        return $dt->render('admin.portfolio.index');
    }

    public function create(): View
    {
        $categories = Category::forPortfolio()->get();
        $portfolio = new Portfolio();
        return view('admin.portfolio.create', compact('categories', 'portfolio'));
    }

    public function store(Request $request): RedirectResponse
    {
        $v = $request->validate([
            'title'               => ['required', 'string', 'max:255'],
            'category_id'         => ['required', 'exists:categories,id'],
            'description'         => ['required', 'string'],
            'thumbnail'           => ['required', 'image', 'mimes:jpeg,png,webp', 'max:5120'],
            'background_image'    => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:5120'],
            'background_mobile_image' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:5120'],
            'client_name'         => ['nullable', 'string', 'max:255'],
            'project_url'         => ['nullable', 'url'],
            'completion_date'     => ['nullable', 'date'],
            'meta_title'          => ['nullable', 'string', 'max:255'],
            'meta_description'    => ['nullable', 'string', 'max:160'],
            'status'              => ['required', 'in:active,inactive'],
            'gallery_files'       => ['nullable', 'array', 'max:10'],
            'gallery_files.*'     => ['image', 'mimes:jpeg,png,webp', 'max:5120'],
        ]);

        $imageService = new ImageService();

        // Upload thumbnail
        if ($request->hasFile('thumbnail')) {
            $result = $imageService->upload(
                $request->file('thumbnail'),
                'portfolio/thumbnails',
                ['thumbnail', 'portfolio_gallery'],
                false
            );
            if ($result['success']) {
                $v['thumbnail'] = $result['path'];
            }
        }

        // Upload background image
        if ($request->hasFile('background_image')) {
            $result = $imageService->upload(
                $request->file('background_image'),
                'portfolio/backgrounds',
                ['hero', 'large'],
                false
            );
            if ($result['success']) {
                $v['background_image'] = $result['path'];
            }
        }

        // Upload mobile background image (shown on screens <= 768px)
        if ($request->hasFile('background_mobile_image')) {
            $result = $imageService->upload(
                $request->file('background_mobile_image'),
                'portfolio/backgrounds',
                ['hero', 'large'],
                false
            );
            if ($result['success']) {
                $v['background_mobile_image'] = $result['path'];
            }
        }

        // Handle gallery images
        $galleryImages = [];
        if ($request->hasFile('gallery_files')) {
            $results = $imageService->uploadMultiple(
                $request->file('gallery_files'),
                'portfolio/gallery',
                ['portfolio_gallery', 'medium']
            );

            foreach ($results as $result) {
                if ($result['success']) {
                    $galleryImages[] = $result['path'];
                }
            }
        }
        $v['gallery_images'] = $galleryImages;

        Portfolio::create($v);

        return redirect()->route('admin.portfolio.index')
            ->with('success', 'Portfolio item created successfully.');
    }

    public function show(Portfolio $portfolio): View
    {
        $portfolio->load('category');
        return view('admin.portfolio.show', compact('portfolio'));
    }

    public function edit(Portfolio $portfolio): View
    {
        $categories = Category::forPortfolio()->get();
        $portfolio->load('category');
        return view('admin.portfolio.edit', compact('portfolio', 'categories'));
    }

    public function update(Request $request, Portfolio $portfolio): RedirectResponse
    {
        $v = $request->validate([
            'title'               => ['required', 'string', 'max:255'],
            'category_id'         => ['required', 'exists:categories,id'],
            'description'         => ['required', 'string'],
            'thumbnail'           => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:5120'],
            'background_image'    => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:5120'],
            'background_mobile_image' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:5120'],
            'client_name'         => ['nullable', 'string', 'max:255'],
            'project_url'         => ['nullable', 'url'],
            'completion_date'     => ['nullable', 'date'],
            'meta_title'          => ['nullable', 'string', 'max:255'],
            'meta_description'    => ['nullable', 'string', 'max:160'],
            'status'              => ['required', 'in:active,inactive'],
            'gallery_files'       => ['nullable', 'array', 'max:10'],
            'gallery_files.*'     => ['image', 'mimes:jpeg,png,webp', 'max:5120'],
            'gallery_order'       => ['nullable', 'array'],
            'gallery_deleted'     => ['nullable', 'string'],
        ]);

        $imageService = new ImageService();

        // Handle thumbnail update
        if ($request->hasFile('thumbnail')) {
            if ($portfolio->thumbnail) {
                $imageService->delete($portfolio->thumbnail, true);
            }
            $result = $imageService->upload(
                $request->file('thumbnail'),
                'portfolio/thumbnails',
                ['thumbnail', 'portfolio_gallery'],
                false
            );
            if ($result['success']) {
                $v['thumbnail'] = $result['path'];
            }
        }

        // Handle background image update
        if ($request->hasFile('background_image')) {
            if ($portfolio->background_image) {
                $imageService->delete($portfolio->background_image, true);
            }
            if ($portfolio->background_mobile_image) {
                $imageService->delete($portfolio->background_mobile_image, true);
            }
            $result = $imageService->upload(
                $request->file('background_image'),
                'portfolio/backgrounds',
                ['hero', 'large'],
                false
            );
            if ($result['success']) {
                $v['background_image'] = $result['path'];
            }
        }

        // Handle mobile background image update (shown on screens <= 768px)
        if ($request->hasFile('background_mobile_image')) {
            if ($portfolio->background_mobile_image) {
                $imageService->delete($portfolio->background_mobile_image, true);
            }
            $result = $imageService->upload(
                $request->file('background_mobile_image'),
                'portfolio/backgrounds',
                ['hero', 'large'],
                false
            );
            if ($result['success']) {
                $v['background_mobile_image'] = $result['path'];
            }
        }

        // Handle gallery images - keep existing and add new
        $galleryImages = [];
        
        // Start with existing gallery
        $galleryImages = $portfolio->getGalleryImages() ?? [];
        
        // Remove deleted images
        if ($request->has('gallery_deleted') && !empty($request->input('gallery_deleted'))) {
            $deletedImages = explode(',', $request->input('gallery_deleted'));
            $deletedImages = array_filter($deletedImages); // Remove empty strings
            
            foreach ($deletedImages as $deletedPath) {
                $deletedPath = trim($deletedPath);
                if ($deletedPath) {
                    // Remove from gallery array
                    $galleryImages = array_filter($galleryImages, fn($img) => $img !== $deletedPath);
                    // Delete the file
                    $imageService->delete($deletedPath, true);
                }
            }
            $galleryImages = array_values($galleryImages); // Re-index array
        }
        
        // Keep existing gallery order if provided (for reordering)
        if ($request->has('gallery_order') && !empty($request->input('gallery_order'))) {
            $orderedImages = array_filter($request->input('gallery_order'));
            if (count($orderedImages) > 0) {
                $galleryImages = $orderedImages;
            }
        }

        // Add new gallery images
        if ($request->hasFile('gallery_files')) {
            $results = $imageService->uploadMultiple(
                $request->file('gallery_files'),
                'portfolio/gallery',
                ['portfolio_gallery', 'medium']
            );

            foreach ($results as $result) {
                if ($result['success']) {
                    $galleryImages[] = $result['path'];
                }
            }
        }

        // Limit to 10 images max
        if (count($galleryImages) > 10) {
            $galleryImages = array_slice($galleryImages, 0, 10);
        }

        $v['gallery_images'] = $galleryImages;

        $portfolio->update($v);

        return redirect()->route('admin.portfolio.index')
            ->with('success', 'Portfolio item updated successfully.');
    }

    public function destroy(Portfolio $portfolio)
    {
        try {
            $imageService = new ImageService();

            // Delete thumbnail and variants
            if ($portfolio->thumbnail) {
                $imageService->delete($portfolio->thumbnail, true);
            }

            // Delete background image and variants
            if ($portfolio->background_image) {
                $imageService->delete($portfolio->background_image, true);
            }
            if ($portfolio->background_mobile_image) {
                $imageService->delete($portfolio->background_mobile_image, true);
            }

            // Delete gallery images and variants
            foreach ($portfolio->getGalleryImages() as $image) {
                $imageService->delete($image, true);
            }

            $portfolio->delete();

            // Return JSON for AJAX requests
            if (request()->wantsJson() || request()->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Portfolio item deleted successfully.'
                ]);
            }

            // Return redirect for regular form submissions
            return redirect()->route('admin.portfolio.index')
                ->with('success', 'Portfolio item deleted.');
        } catch (\Exception $e) {
            // Return error response for AJAX requests
            if (request()->wantsJson() || request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error deleting portfolio: ' . $e->getMessage()
                ], 500);
            }

            // Return back with error for regular form submissions
            return redirect()->back()->with('error', 'Error deleting portfolio: ' . $e->getMessage());
        }
    }

    /**
     * Get portfolios by category (API endpoint for filtering)
     */
    public function getByCategory(Category $category, Request $request): JsonResponse
    {
        $perPage = $request->input('per_page', 8);
        $portfolios = $category->portfolios()
            ->active()
            ->paginate($perPage);

        return response()->json($portfolios);
    }

    /**
     * Search portfolios (API endpoint)
     */
    public function search(Request $request): JsonResponse
    {
        $query = $request->input('q', '');
        $perPage = $request->input('per_page', 8);

        $portfolios = Portfolio::active()
            ->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%")
                  ->orWhere('client_name', 'like', "%{$query}%");
            })
            ->paginate($perPage);

        return response()->json($portfolios);
    }

    /**
     * Bulk action - change status
     */
    public function bulkChangeStatus(Request $request): JsonResponse
    {
        $v = $request->validate([
            'ids'    => ['required', 'array'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        Portfolio::whereIn('id', $v['ids'])->update(['status' => $v['status']]);

        return response()->json(['message' => 'Status updated successfully']);
    }

    /**
     * Bulk action - delete
     */
    public function bulkDelete(Request $request): JsonResponse
    {
        $v = $request->validate([
            'ids' => ['required', 'array'],
        ]);

        $imageService = new ImageService();
        $portfolios = Portfolio::whereIn('id', $v['ids'])->get();

        foreach ($portfolios as $portfolio) {
            // Delete thumbnail and variants
            if ($portfolio->thumbnail) {
                $imageService->delete($portfolio->thumbnail, true);
            }

            // Delete background image and variants
            if ($portfolio->background_image) {
                $imageService->delete($portfolio->background_image, true);
            }
            if ($portfolio->background_mobile_image) {
                $imageService->delete($portfolio->background_mobile_image, true);
            }

            // Delete gallery images and variants
            foreach ($portfolio->getGalleryImages() as $image) {
                $imageService->delete($image, true);
            }

            $portfolio->delete();
        }

        return response()->json(['message' => 'Items deleted successfully']);
    }
}

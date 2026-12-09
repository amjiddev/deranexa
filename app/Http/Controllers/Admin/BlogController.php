<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\BlogDataTable;
use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Category;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BlogController extends Controller
{
    protected function ensureBlogHeroImageColumn(): void
    {
        if (Schema::hasTable('blogs') && !Schema::hasColumn('blogs', 'hero_image')) {
            Schema::table('blogs', function (Blueprint $table) {
                $table->string('hero_image')->nullable()->after('thumbnail');
            });
        }
    }

    public function index(BlogDataTable $dt): View|JsonResponse
    {
        return $dt->render('admin.blog.index');
    }

    public function create(): View
    {
        $categories = Category::where('type', 'blog')->active()->get();
        $blog = new Blog();
        return view('admin.blog.create', compact('categories', 'blog'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureBlogHeroImageColumn();

        try {
            \Log::info('Blog store request received', ['request_data' => $request->except(['content', 'thumbnail', 'hero_image'])]);
            
            $v = $request->validate([
                'title'            => ['required', 'string', 'max:255'],
                'category_id'      => ['nullable', 'exists:categories,id'],
                'content'          => ['required', 'string'],
                'thumbnail'        => ['nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:5120'],
                'hero_image'       => ['nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:5120'],
                'published_date'   => ['nullable', 'date'],
                'meta_title'       => ['nullable', 'string', 'max:255'],
                'meta_description' => ['nullable', 'string', 'max:160'],
                'tags'             => ['nullable', 'string'],
                'status'           => ['required', 'in:draft,published,archived'],
            ]);

            \Log::info('Blog validation passed', ['title' => $v['title']]);

            // Generate slug
            $v['slug'] = Str::slug($v['title']) . '-' . Str::random(5);

            // Handle thumbnail upload with ImageService
            if ($request->hasFile('thumbnail')) {
                \Log::info('Processing thumbnail upload');
                $imageService = new \App\Services\ImageService();
                $result = $imageService->upload(
                    $request->file('thumbnail'),
                    'blogs',
                    ['thumbnail', 'blog_featured'],
                    false
                );

                \Log::info('ImageService upload result', $result);

                if ($result['success']) {
                    $v['thumbnail'] = $result['path'];
                } else {
                    \Log::warning('Blog thumbnail upload failed', ['message' => $result['message']]);
                }
            }

            // Handle hero image upload with ImageService
            if ($request->hasFile('hero_image')) {
                \Log::info('Processing hero image upload');
                $imageService = new \App\Services\ImageService();
                $result = $imageService->upload(
                    $request->file('hero_image'),
                    'blogs',
                    ['hero_background'],
                    false
                );

                \Log::info('ImageService hero image upload result', $result);

                if ($result['success']) {
                    $v['hero_image'] = $result['path'];
                } else {
                    \Log::warning('Blog hero image upload failed', ['message' => $result['message']]);
                }
            }

            // Parse tags
            if (!empty($v['tags'])) {
                $v['tags'] = array_map('trim', explode(',', $v['tags']));
            }

            // Set author to current user
            $v['author_id'] = auth()->id();

            \Log::info('Creating blog with data', ['data' => $v]);

            $blog = Blog::create($v);
            
            \Log::info('Blog post created successfully', ['blog_id' => $blog->id, 'title' => $blog->title]);

            return redirect()->route('admin.blog.index')
                ->with('success', 'Blog post created successfully.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::warning('Blog validation failed', ['errors' => $e->errors()]);
            throw $e;
        } catch (\Exception $e) {
            \Log::error('Blog creation error', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create blog post: ' . $e->getMessage());
        }
    }

    public function show(Blog $blog): View
    {
        $blog->load('category', 'author');
        $relatedPosts = $blog->getRelatedPosts(3);
        return view('admin.blog.show', compact('blog', 'relatedPosts'));
    }

    public function edit(Blog $blog): View
    {
        $blog->load('category', 'author');
        $categories = Category::where('type', 'blog')->active()->get();
        return view('admin.blog.edit', compact('blog', 'categories'));
    }

    public function update(Request $request, Blog $blog): RedirectResponse
    {
        $this->ensureBlogHeroImageColumn();

        $v = $request->validate([
            'title'            => ['required', 'string', 'max:255'],
            'category_id'      => ['nullable', 'exists:categories,id'],
            'content'          => ['required', 'string'],
            'thumbnail'        => ['nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:5120'],
            'hero_image'       => ['nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:5120'],
            'published_date'   => ['nullable', 'date'],
            'meta_title'       => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:160'],
            'tags'             => ['nullable', 'string'],
            'status'           => ['required', 'in:draft,published,archived'],
        ]);

        // Handle thumbnail upload with ImageService
        if ($request->hasFile('thumbnail')) {
            $imageService = new \App\Services\ImageService();
            
            // Delete old image if exists
            if ($blog->thumbnail) {
                $imageService->delete($blog->thumbnail, true);
            }

            // Upload new image
            $result = $imageService->upload(
                $request->file('thumbnail'),
                'blogs',
                ['thumbnail', 'blog_featured'],
                false
            );

            if ($result['success']) {
                $v['thumbnail'] = $result['path'];
            }
        }

        // Handle hero image upload with ImageService
        if ($request->hasFile('hero_image')) {
            $imageService = new \App\Services\ImageService();
            
            // Delete old image if exists
            if ($blog->hero_image) {
                $imageService->delete($blog->hero_image, true);
            }

            // Upload new image
            $result = $imageService->upload(
                $request->file('hero_image'),
                'blogs',
                ['hero_background'],
                false
            );

            if ($result['success']) {
                $v['hero_image'] = $result['path'];
            }
        }

        // Parse tags
        if (!empty($v['tags'])) {
            $v['tags'] = array_map('trim', explode(',', $v['tags']));
        }

        $blog->update($v);

        return redirect()->route('admin.blog.index')
            ->with('success', 'Blog post updated successfully.');
    }

    public function destroy(Blog $blog): Response|JsonResponse
    {
        $imageService = new \App\Services\ImageService();
        
        // Delete thumbnail and all variants if exists
        if ($blog->thumbnail) {
            $imageService->delete($blog->thumbnail, true);
        }

        // Delete hero image and all variants if exists
        if ($blog->hero_image) {
            $imageService->delete($blog->hero_image, true);
        }

        $blog->delete();
        
        // Return JSON for AJAX requests
        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Blog post deleted successfully.'
            ], 200);
        }

        return redirect()->route('admin.blog.index')
            ->with('success', 'Blog post deleted successfully.');
    }
}

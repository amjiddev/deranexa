<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Category;
use App\Services\QueryCacheService;
use Illuminate\View\View;

class BlogController extends Controller
{
    /**
     * Display a listing of published blog posts.
     */
    public function index(): View
    {
        // Use pagination for blog posts (don't cache paginated results)
        $blogs = Blog::published()
            ->with(['category', 'author'])
            ->select(['id', 'title', 'slug', 'thumbnail', 'published_date', 'category_id', 'author_id'])
            ->latest('published_date')
            ->paginate(9);

        // Use cached categories and featured posts
        $categories = QueryCacheService::getBlogCategories();
        $featuredPosts = QueryCacheService::getRecentBlogPosts(3);

        return view('frontend.blog.index', compact('blogs', 'categories', 'featuredPosts'));
    }

    /**
     * Display a single blog post.
     */
    public function show(string $slug): View
    {
        $blog = Blog::published()
            ->where('slug', $slug)
            ->with(['category', 'author'])
            ->firstOrFail();

        // Get latest 3 other published blogs (excluding current)
        $otherBlogs = Blog::published()
            ->where('id', '!=', $blog->id)
            ->with(['category', 'author'])
            ->select(['id', 'title', 'slug', 'thumbnail', 'published_date', 'category_id', 'author_id'])
            ->latest('published_date')
            ->get();

        $relatedPosts = $blog->getRelatedPosts(3);

        return view('frontend.blog.show', compact('blog', 'relatedPosts', 'otherBlogs'));
    }

    /**
     * Display blog posts filtered by category.
     */
    public function byCategory(Category $category): View
    {
        // Use pagination for category posts (don't cache paginated results)
        $blogs = Blog::published()
            ->byCategory($category->id)
            ->with(['category', 'author'])
            ->select(['id', 'title', 'slug', 'thumbnail', 'published_date', 'category_id', 'author_id'])
            ->latest('published_date')
            ->paginate(9);

        // Use cached categories
        $categories = QueryCacheService::getBlogCategories();

        return view('frontend.blog.category', compact('blogs', 'categories', 'category'));
    }
}

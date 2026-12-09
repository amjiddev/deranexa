<?php

namespace Tests\Unit\Models;

use App\Models\Blog;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogTest extends TestCase
{
    use RefreshDatabase;

    public function test_blog_can_be_created()
    {
        $category = Category::factory()->create(['type' => 'blog']);
        $author = User::factory()->create();
        
        $blog = Blog::create([
            'title' => 'Test Blog Post',
            'slug' => 'test-blog-post',
            'content' => 'Test content',
            'category_id' => $category->id,
            'author_id' => $author->id,
            'status' => 'published',
        ]);

        $this->assertDatabaseHas('blogs', [
            'title' => 'Test Blog Post',
            'slug' => 'test-blog-post',
            'status' => 'published',
        ]);
    }

    public function test_blog_belongs_to_category_and_author()
    {
        $category = Category::factory()->create(['type' => 'blog']);
        $author = User::factory()->create();
        $blog = Blog::factory()->create([
            'category_id' => $category->id,
            'author_id' => $author->id,
        ]);

        $this->assertEquals($category->id, $blog->category->id);
        $this->assertEquals($author->id, $blog->author->id);
    }

    public function test_blog_published_scope()
    {
        Blog::factory()->create(['status' => 'published']);
        Blog::factory()->create(['status' => 'draft']);

        $publishedBlogs = Blog::published()->get();

        $this->assertCount(1, $publishedBlogs);
        $this->assertEquals('published', $publishedBlogs->first()->status);
    }

    public function test_blog_featured_scope()
    {
        Blog::factory()->create(['featured' => true, 'status' => 'published']);
        Blog::factory()->create(['featured' => false, 'status' => 'published']);

        $featuredBlogs = Blog::featured()->get();

        $this->assertCount(1, $featuredBlogs);
        $this->assertTrue($featuredBlogs->first()->featured);
    }

    public function test_blog_by_category_scope()
    {
        $category1 = Category::factory()->create(['type' => 'blog']);
        $category2 = Category::factory()->create(['type' => 'blog']);

        Blog::factory()->create(['category_id' => $category1->id]);
        Blog::factory()->create(['category_id' => $category2->id]);

        $blogsByCategory = Blog::byCategory($category1->id)->get();

        $this->assertCount(1, $blogsByCategory);
        $this->assertEquals($category1->id, $blogsByCategory->first()->category_id);
    }

    public function test_blog_get_related_posts_method()
    {
        $category = Category::factory()->create(['type' => 'blog']);
        $blog = Blog::factory()->create(['category_id' => $category->id, 'status' => 'published']);
        
        // Create related posts in same category
        Blog::factory()->count(3)->create([
            'category_id' => $category->id,
            'status' => 'published'
        ]);

        $relatedPosts = $blog->getRelatedPosts(2);

        $this->assertCount(2, $relatedPosts);
        $this->assertNotContains($blog->id, $relatedPosts->pluck('id'));
    }

    public function test_blog_excerpt_is_generated_from_content()
    {
        $longContent = str_repeat('This is a long content. ', 50);
        $blog = Blog::factory()->create(['content' => $longContent]);

        $excerpt = $blog->excerpt;

        $this->assertNotEmpty($excerpt);
        $this->assertLessThan(strlen($longContent), strlen($excerpt));
    }
}
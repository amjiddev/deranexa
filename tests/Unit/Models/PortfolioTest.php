<?php

namespace Tests\Unit\Models;

use App\Models\Portfolio;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_portfolio_can_be_created()
    {
        $category = Category::factory()->create(['type' => 'portfolio']);
        
        $portfolio = Portfolio::create([
            'title' => 'Test Portfolio',
            'slug' => 'test-portfolio',
            'description' => 'Test description',
            'category_id' => $category->id,
            'status' => 'active',
            'order' => 1,
        ]);

        $this->assertDatabaseHas('portfolios', [
            'title' => 'Test Portfolio',
            'slug' => 'test-portfolio',
            'status' => 'active',
        ]);
    }

    public function test_portfolio_belongs_to_category()
    {
        $category = Category::factory()->create(['type' => 'portfolio']);
        $portfolio = Portfolio::factory()->create(['category_id' => $category->id]);

        $this->assertEquals($category->id, $portfolio->category->id);
    }

    public function test_portfolio_active_scope()
    {
        Portfolio::factory()->create(['status' => 'active']);
        Portfolio::factory()->create(['status' => 'draft']);

        $activePortfolios = Portfolio::active()->get();

        $this->assertCount(1, $activePortfolios);
        $this->assertEquals('active', $activePortfolios->first()->status);
    }

    public function test_portfolio_ordered_scope()
    {
        Portfolio::factory()->create(['order' => 3]);
        Portfolio::factory()->create(['order' => 1]);
        Portfolio::factory()->create(['order' => 2]);

        $orderedPortfolios = Portfolio::ordered()->get();

        $this->assertEquals(1, $orderedPortfolios->first()->order);
        $this->assertEquals(2, $orderedPortfolios->skip(1)->first()->order);
        $this->assertEquals(3, $orderedPortfolios->last()->order);
    }

    public function test_portfolio_by_category_scope()
    {
        $category1 = Category::factory()->create(['type' => 'portfolio']);
        $category2 = Category::factory()->create(['type' => 'portfolio']);

        Portfolio::factory()->create(['category_id' => $category1->id]);
        Portfolio::factory()->create(['category_id' => $category2->id]);

        $portfoliosByCategory = Portfolio::byCategory($category1->id)->get();

        $this->assertCount(1, $portfoliosByCategory);
        $this->assertEquals($category1->id, $portfoliosByCategory->first()->category_id);
    }

    public function test_portfolio_cache_is_cleared_on_save()
    {
        $portfolio = Portfolio::factory()->create();
        
        // Simulate cache
        cache(['portfolio_items' => 'cached_data']);
        $this->assertEquals('cached_data', cache('portfolio_items'));

        // Update portfolio should clear cache through observer
        $portfolio->update(['title' => 'Updated Title']);
        
        // Cache should be cleared
        $this->assertNull(cache('portfolio_items'));
    }

    public function test_portfolio_featured_image_accessor()
    {
        $portfolio = Portfolio::factory()->create([
            'featured_image' => 'portfolio-image.jpg'
        ]);

        $this->assertStringContainsString('portfolio-image.jpg', $portfolio->featured_image);
    }
}
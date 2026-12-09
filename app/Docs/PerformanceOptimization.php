<?php

/**
 * PERFORMANCE OPTIMIZATION GUIDE
 * 
 * Complete guide for application caching, query optimization, and performance tools
 * 
 * ============================================================================
 * CACHING STRATEGY
 * ============================================================================
 * 
 * Cache Driver: file (default), configurable to Redis
 * Default TTL: 86400 seconds (1 day)
 * 
 * Cache is automatically invalidated on model events:
 * - Created: Clears relevant content cache
 * - Updated: Clears relevant content cache
 * - Deleted: Clears relevant content cache
 * 
 * ============================================================================
 * CACHE KEYS
 * ============================================================================
 * 
 * SETTINGS:
 * - general_settings          Settings like site name, description
 * - landing_page_settings     Landing page configuration
 * - about_page_settings       About page settings
 * - contact_page_settings     Contact page configuration
 * 
 * CONTENT:
 * - services_with_subservices All services with their subservices
 * - testimonials              All active testimonials
 * - blog_categories           Blog categories
 * - portfolio_categories      Portfolio categories
 * - kpi_sections              KPI section data
 * - brands                    Brand/partner logos
 * - portfolio_items           Active portfolio items
 * 
 * ============================================================================
 * CACHE SERVICE USAGE
 * ============================================================================
 * 
 * Get or Create Cache:
 * --------------------
 * use App\Services\CacheService;
 * 
 * $data = CacheService::remember('my_key', function() {
 *     return MyModel::get();
 * }, 86400);  // TTL in seconds
 * 
 * Get Cached Value:
 * -----------------
 * $data = CacheService::get('my_key');
 * 
 * Put Value in Cache:
 * -------------------
 * CacheService::put('my_key', $value, 86400);
 * 
 * Forget Cache:
 * --------
 * CacheService::forget('my_key');
 * 
 * Forget Multiple:
 * ----------------
 * CacheService::forgetMany(['key1', 'key2', 'key3']);
 * 
 * Check if Exists:
 * ----------------
 * if (CacheService::has('my_key')) {
 *     // Cache exists
 * }
 * 
 * ============================================================================
 * QUERY CACHE SERVICE
 * ============================================================================
 * 
 * Pre-built cached queries:
 * 
 * use App\Services\QueryCacheService;
 * 
 * $services = QueryCacheService::getServicesWithSubservices();
 * $testimonials = QueryCacheService::getTestimonials();
 * $categories = QueryCacheService::getBlogCategories();
 * $brands = QueryCacheService::getBrands();
 * $kpis = QueryCacheService::getKpiSections();
 * $portfolio = QueryCacheService::getPortfolioItems();
 * $settings = QueryCacheService::getGeneralSettings();
 * 
 * ============================================================================
 * MODEL OBSERVERS - AUTOMATIC CACHE INVALIDATION
 * ============================================================================
 * 
 * Observers are automatically registered in AppServiceProvider:
 * 
 * - ServiceObserver → Clears 'services_with_subservices' on change
 * - TestimonialObserver → Clears 'testimonials' on change
 * - CategoryObserver → Clears 'blog_categories' or 'portfolio_categories'
 * - PortfolioObserver → Clears 'portfolio_items' on change
 * - BrandObserver → Clears 'brands' on change
 * - KpiObserver → Clears 'kpi_sections' on change
 * 
 * Example Flow:
 * 1. User creates new Service in admin
 * 2. ServiceObserver::created() fires
 * 3. Cache key 'services_with_subservices' is automatically cleared
 * 4. Next request regenerates fresh data
 * 
 * ============================================================================
 * QUERY OPTIMIZATION
 * ============================================================================
 * 
 * 1. EAGER LOADING
 * ----------------
 * 
 * Bad (N+1 problem):
 *   $services = Service::all();
 *   foreach ($services as $service) {
 *       echo $service->subServices; // Query for each service!
 *   }
 * 
 * Good (Eager loading):
 *   $services = Service::with('subServices')->get();
 *   foreach ($services as $service) {
 *       echo $service->subServices; // Already loaded!
 *   }
 * 
 * Using Scopes:
 *   $services = Service::optimized()->get();  // Uses with() + select()
 * 
 * Using QueryCacheService:
 *   $services = QueryCacheService::getServicesWithSubservices();
 * 
 * 2. SELECT SPECIFIC COLUMNS
 * ---------------------------
 * 
 * Bad (Loads all columns):
 *   $users = User::all();
 * 
 * Good (Load only needed columns):
 *   $users = User::select('id', 'name', 'email')->get();
 * 
 * Example in Service model:
 *   Service::select(['id', 'title', 'slug', 'icon', 'order'])->get();
 * 
 * 3. CHUNK LARGE DATASETS
 * -----------------------
 * 
 * For processing thousands of records:
 * 
 *   User::chunk(1000, function($users) {
 *       foreach ($users as $user) {
 *           // Process user
 *       }
 *   });
 * 
 * 4. DATABASE INDEXING
 * --------------------
 * 
 * Add indexes to frequently queried columns:
 * 
 *   Schema::table('services', function (Blueprint $table) {
 *       $table->index('slug');
 *       $table->index('status');
 *       $table->index('created_at');
 *   });
 * 
 * Common columns to index:
 * - slug (for route lookups)
 * - status (for filtering)
 * - category_id (for filtering)
 * - created_at (for sorting)
 * - user_id (for user-specific queries)
 * 
 * ============================================================================
 * CACHE ARTISAN COMMANDS
 * ============================================================================
 * 
 * View Cache Statistics:
 * ----------------------
 * php artisan cache:manage stats
 * 
 * Output:
 *   Cache Driver: file
 *   Default TTL: 86400 seconds (1 day)
 *   Defined Keys: 11
 *   Keys in Use: 8
 *   
 *   Cache Keys:
 *     [✓] general_settings
 *     [✓] landing_page_settings
 *     [✗] about_page_settings
 *     ...
 * 
 * Clear Settings Cache:
 * --------------------
 * php artisan cache:manage clear-settings
 * 
 * Clear Content Cache:
 * --------------------
 * php artisan cache:manage clear-content
 * 
 * Clear All Cache:
 * ----------------
 * php artisan cache:manage clear-all
 * 
 * Laravel Built-in Commands:
 * ---------------------------
 * php artisan cache:clear           Clear all cache
 * php artisan view:clear            Clear view cache
 * php artisan route:clear           Clear route cache
 * php artisan config:clear          Clear config cache
 * php artisan config:cache          Create config cache (production)
 * php artisan route:cache           Create route cache (production)
 * php artisan view:cache            Create view cache (production)
 * 
 * ============================================================================
 * DEBUGGING & MONITORING
 * ============================================================================
 * 
 * 1. LARAVEL DEBUGBAR (Development)
 * ---------------------------------
 * 
 * Installation:
 *   composer require barryvdh/laravel-debugbar --dev
 * 
 * Features:
 * - View all database queries
 * - Query execution time
 * - Cache operations
 * - View rendering time
 * - Request/response data
 * 
 * Usage:
 * - Debugbar appears at bottom of page in development
 * - Click to expand and inspect queries
 * - Identify N+1 problems
 * - Monitor cache hits/misses
 * 
 * 2. CACHE DEBUGGING
 * ------------------
 * 
 * Check cache driver in .env:
 *   CACHE_DRIVER=file
 * 
 * For development (immediate reflection):
 *   CACHE_DRIVER=file
 * 
 * For production (faster, requires Redis):
 *   CACHE_DRIVER=redis
 * 
 * Monitor cache directory:
 *   storage/framework/cache/
 * 
 * 3. DATABASE QUERY LOGGING
 * -------------------------
 * 
 * Enable in development:
 *   DB::listen(function ($query) {
 *       Log::info($query->sql, $query->bindings);
 *   });
 * 
 * View logs:
 *   storage/logs/laravel.log
 * 
 * ============================================================================
 * CACHING IN CONTROLLERS
 * ============================================================================
 * 
 * Example 1: Blog Index
 * ---------------------
 * public function index()
 * {
 *     $blogs = QueryCacheService::cachedGet('blogs_active', 
 *         Blog::where('status', 'published')
 *            ->orderBy('created_at', 'desc')
 *     );
 *     
 *     return view('blog.index', ['blogs' => $blogs]);
 * }
 * 
 * Example 2: Settings Page
 * -------------------------
 * public function show()
 * {
 *     $settings = QueryCacheService::getGeneralSettings();
 *     return view('settings', ['settings' => $settings]);
 * }
 * 
 * Example 3: API Endpoint
 * -----------------------
 * public function getServices()
 * {
 *     $services = QueryCacheService::getServicesWithSubservices();
 *     return response()->json($services);
 * }
 * 
 * ============================================================================
 * PRODUCTION OPTIMIZATION
 * ============================================================================
 * 
 * 1. Configuration Optimization
 * ----------------------------
 * 
 * Cache configuration:
 *   php artisan config:cache
 * 
 * Cache routes:
 *   php artisan route:cache
 * 
 * Cache views:
 *   php artisan view:cache
 * 
 * Optimize autoloader:
 *   composer install --optimize-autoloader --no-dev
 * 
 * 2. Use Redis for Caching (Recommended)
 * -----------------------------------
 * 
 * Edit config/cache.php:
 *   'default' => env('CACHE_DRIVER', 'redis')
 * 
 * Edit .env:
 *   CACHE_DRIVER=redis
 *   REDIS_HOST=127.0.0.1
 *   REDIS_PORT=6379
 * 
 * Install Redis:
 *   - Linux: apt-get install redis-server
 *   - Docker: docker run -d -p 6379:6379 redis
 *   - Windows: Use WSL or Docker
 * 
 * 3. Enable OPcache (PHP)
 * -----------------------
 * 
 * Edit php.ini:
 *   opcache.enable=1
 *   opcache.memory_consumption=128
 *   opcache.interned_strings_buffer=8
 *   opcache.max_accelerated_files=4000
 *   opcache.revalidate_freq=60
 * 
 * 4. Use CDN for Static Assets
 * ----------------------------
 * 
 * Configure .env:
 *   ASSET_URL=https://cdn.example.com
 * 
 * In Blade:
 *   <img src="{{ asset('image.jpg') }}" />
 * 
 * 5. Database Optimization
 * -----------------------
 * 
 * - Add indexes on commonly searched/sorted columns
 * - Use EXPLAIN to analyze queries
 * - Monitor slow query log
 * - Use read replicas if needed
 * - Optimize JOIN queries
 * - Denormalize data if needed (with caution)
 * 
 * ============================================================================
 * PERFORMANCE CHECKLIST
 * ============================================================================
 * 
 * CACHING:
 * ☐ CacheService configured
 * ☐ Model observers registered
 * ☐ QueryCacheService imported in controllers
 * ☐ Cache keys defined in CacheService
 * ☐ TTL appropriate for content freshness
 * 
 * QUERIES:
 * ☐ Eager loading with with()
 * ☐ Select specific columns
 * ☐ Database indexes added
 * ☐ N+1 queries eliminated
 * ☐ Chunk used for large datasets
 * 
 * PRODUCTION:
 * ☐ php artisan optimize
 * ☐ php artisan config:cache
 * ☐ php artisan route:cache
 * ☐ php artisan view:cache
 * ☐ Redis configured (optional but recommended)
 * ☐ OPcache enabled
 * ☐ CDN configured for assets
 * ☐ Database indexes verified
 * 
 * MONITORING:
 * ☐ Debugbar installed (development)
 * ☐ Telescope installed (optional)
 * ☐ Query logging enabled
 * ☐ Cache statistics monitored
 * ☐ Performance metrics tracked
 * 
 * ============================================================================
 * TROUBLESHOOTING
 * ============================================================================
 * 
 * Q: Cache not being cleared when I update content
 * A: Check that observers are registered in AppServiceProvider
 * 
 * Q: Stale data displayed
 * A: Manually clear cache: php artisan cache:manage clear-all
 * 
 * Q: Queries still slow despite caching
 * A: Check for N+1 problems, ensure eager loading used
 * 
 * Q: Cache driver errors
 * A: Check storage/framework/cache/ has write permissions
 * 
 * Q: Redis not working
 * A: Verify Redis installed, running, and connection details in .env
 * 
 * ============================================================================
 */

class PerformanceOptimization
{
    // See documentation above
}

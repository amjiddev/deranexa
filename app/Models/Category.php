<?php

namespace App\Models;

use Database\Factories\CategoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Category extends Model
{
    /** @use HasFactory<CategoryFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'type',
        'order',
    ];

    protected function casts(): array
    {
        return [
            'order' => 'integer',
        ];
    }

    // ── Relationships ──────────────────────────────────────────

    public function portfolios(): HasMany
    {
        return $this->hasMany(Portfolio::class)->orderByDesc('completion_date');
    }

    public function blogs(): HasMany
    {
        return $this->hasMany(Blog::class)->orderByDesc('created_at');
    }

    // ── Scopes ─────────────────────────────────────────────────

    public function scopeForPortfolio($query)
    {
        return $query->where('type', 'portfolio')->orderBy('order');
    }

    public function scopeForBlog($query)
    {
        return $query->where('type', 'blog')->orderBy('order');
    }

    public function scopeActive($query)
    {
        return $query->whereNull('deleted_at');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    // ── Mutators ────────────────────────────────────────────────

    /**
     * Automatically generate slug from name if not provided.
     */
    public function setNameAttribute($value)
    {
        $this->attributes['name'] = $value;
        
        if (!($this->attributes['slug'] ?? false)) {
            $this->attributes['slug'] = Str::slug($value);
        }
    }

    // ── Methods ─────────────────────────────────────────────────

    /**
     * Get portfolio count.
     */
    public function getPortfolioCount(): int
    {
        return $this->portfolios()->active()->count();
    }

    /**
     * Get active portfolios.
     */
    public function getActivePortfolios()
    {
        return $this->portfolios()->active()->orderByDesc('completion_date')->get();
    }

    /**
     * Get active blogs.
     */
    public function getActiveBlogs()
    {
        return $this->blogs()->where('status', 'active')->orderByDesc('created_at')->get();
    }
}

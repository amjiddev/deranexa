<?php

namespace App\Models;

use App\Support\LlmsContentGenerator;
use Database\Factories\ServiceFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Service extends Model
{
    /** @use HasFactory<ServiceFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'hero_image',
        'hero_description',
        'hero_mobile_image',
        'card_image',
        'thumbnail',
        'icon',
        'show_on_landing',
        'order',
        'meta_title',
        'meta_description',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'show_on_landing' => 'boolean',
            'order'           => 'integer',
            'faqs'            => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::saved(fn () => LlmsContentGenerator::clearCache());
        static::deleted(fn () => LlmsContentGenerator::clearCache());
    }

    // ── Relationships ──────────────────────────────────────────

    public function subServices(): HasMany
    {
        return $this->hasMany(SubService::class)->orderBy('order');
    }

    // ── Scopes ─────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeShowOnLanding($query)
    {
        return $query->where('show_on_landing', true)->where('status', 'active');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    public function scopeWithSubServices($query)
    {
        return $query->with('subServices');
    }

    public function scopeOptimized($query)
    {
        return $query->with('subServices')->select(['id', 'title', 'slug', 'description', 'icon', 'order', 'status']);
    }

    // ── Mutators ────────────────────────────────────────────────

    /**
     * Automatically generate slug from title if not provided.
     */
    public function setTitleAttribute($value)
    {
        $this->attributes['title'] = $value;
        
        if (!($this->attributes['slug'] ?? false)) {
            $this->attributes['slug'] = Str::slug($value) . '-' . Str::random(5);
        }
    }

    // ── Methods ─────────────────────────────────────────────────

    /**
     * Get FAQ items as array.
     */
    public function getFaqs(): array
    {
        return $this->faqs ?? [];
    }

    /**
     * Get active sub-services.
     */
    public function getActiveSubServices()
    {
        return $this->subServices()->active()->ordered()->get();
    }

    /**
     * Check if service has FAQs.
     */
    public function hasFaqs(): bool
    {
        return !empty($this->faqs);
    }

    /**
     * Get thumbnail URL.
     */
    public function getThumbnailUrl(): ?string
    {
        return $this->thumbnail ? asset('storage/' . $this->thumbnail) : null;
    }

    /**
     * Get hero image URL.
     */
    public function getHeroImageUrl(): ?string
    {
        return $this->hero_image ? asset('storage/' . $this->hero_image) : null;
    }

    /**
     * Get card image URL.
     */
    public function getCardImageUrl(): ?string
    {
        return $this->card_image ? asset('storage/' . $this->card_image) : null;
    }
}

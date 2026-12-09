<?php

namespace App\Models;

use Database\Factories\SubServiceFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class SubService extends Model
{
    /** @use HasFactory<SubServiceFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'service_id',
        'description',
        'hero_image',
        'hero_description',
        'hero_mobile_image',
        'card_image',
        'icon',
        'show_on_landing',
        'order',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'show_on_landing' => 'boolean',
            'order'           => 'integer',
        ];
    }

    // ── Relationships ──────────────────────────────────────────

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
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
     * Get the full slug path (parent-slug/sub-slug).
     */
    public function getFullSlug(): string
    {
        return $this->service->slug . '/' . $this->slug;
    }

    /**
     * Get parent service name.
     */
    public function getServiceName(): string
    {
        return $this->service->title ?? 'Unknown';
    }

    /**
     * Get hero image URL.
     */
    public function getHeroImageUrl(): ?string
    {
        return $this->hero_image ? asset('storage/' . $this->hero_image) : null;
    }

    /**
     * Get mobile (portrait) hero image URL, for screens <= 768px.
     * Returns null when no mobile image is set — callers fall back
     * to the desktop hero image.
     */
    public function getHeroMobileImageUrl(): ?string
    {
        return $this->hero_mobile_image ? asset('storage/' . $this->hero_mobile_image) : null;
    }

    /**
     * Get card image URL.
     */
    public function getCardImageUrl(): ?string
    {
        return $this->card_image ? asset('storage/' . $this->card_image) : null;
    }
}

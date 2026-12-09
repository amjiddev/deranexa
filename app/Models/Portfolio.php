<?php

namespace App\Models;

use Database\Factories\PortfolioFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Portfolio extends Model
{
    /** @use HasFactory<PortfolioFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'category_id',
        'description',
        'thumbnail',
        'background_image',
        'background_mobile_image',
        'gallery_images',
        'client_name',
        'project_url',
        'completion_date',
        'meta_title',
        'meta_description',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'completion_date' => 'date',
            'gallery_images'  => 'array',
        ];
    }

    // ── Relationships ──────────────────────────────────────────

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // ── Scopes ─────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    public function scopeOrdered($query)
    {
        return $query->orderByDesc('completion_date');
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
     * Get gallery images array.
     */
    public function getGalleryImages(): array
    {
        return $this->gallery_images ?? [];
    }

    /**
     * Add image to gallery.
     */
    public function addGalleryImage(string $imagePath): void
    {
        $images = $this->getGalleryImages();
        $images[] = $imagePath;
        $this->update(['gallery_images' => $images]);
    }

    /**
     * Remove image from gallery.
     */
    public function removeGalleryImage(string $imagePath): void
    {
        $images = $this->getGalleryImages();
        $images = array_filter($images, fn($img) => $img !== $imagePath);
        $this->update(['gallery_images' => array_values($images)]);
    }

    /**
     * Reorder gallery images.
     */
    public function reorderGalleryImages(array $order): void
    {
        $this->update(['gallery_images' => $order]);
    }

    /**
     * Get thumbnail URL.
     */
    public function getThumbnailUrl(): ?string
    {
        return $this->thumbnail ? asset('storage/' . $this->thumbnail) : null;
    }

    /**
     * Get mobile (portrait) background image URL, for screens <= 768px.
     * Returns null when no mobile image is set — callers fall back
     * to the desktop background image.
     */
    public function getBackgroundMobileImageUrl(): ?string
    {
        return $this->background_mobile_image ? asset('storage/' . $this->background_mobile_image) : null;
    }

    /**
     * Get gallery image URLs.
     */
    public function getGalleryUrls(): array
    {
        return array_map(
            fn($image) => asset('storage/' . $image),
            $this->getGalleryImages()
        );
    }

    /**
     * Check if portfolio has gallery images.
     */
    public function hasGallery(): bool
    {
        return count($this->getGalleryImages()) > 0;
    }

    /**
     * Get category name.
     */
    public function getCategoryName(): string
    {
        return $this->category->name ?? 'Uncategorized';
    }

    /**
     * Get completion date formatted.
     */
    public function getCompletionDateFormatted(): string
    {
        return $this->completion_date?->format('M Y') ?? 'N/A';
    }
}

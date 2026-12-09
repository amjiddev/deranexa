<?php

namespace App\Models;

use Database\Factories\TestimonialFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Testimonial extends Model
{
    /** @use HasFactory<TestimonialFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'customer_name',
        'title',
        'company',
        'review',
        'rating',
        'image',
        'order',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'order'  => 'integer',
        ];
    }

    // ── Scopes ─────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    // ── Validation ─────────────────────────────────────────────

    /**
     * Validate rating is between 1 and 5.
     */
    public static function validateRating($rating)
    {
        return $rating >= 1 && $rating <= 5;
    }

    // ── Methods ────────────────────────────────────────────────

    /**
     * Get image URL.
     */
    public function getImageUrl(): ?string
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }

    /**
     * Get star rating as HTML.
     */
    public function getStarRating(): string
    {
        $stars = '';
        for ($i = 1; $i <= 5; $i++) {
            $stars .= $i <= $this->rating ? '★' : '☆';
        }
        return $stars;
    }

    /**
     * Get title or position display.
     */
    public function getPositionDisplay(): string
    {
        if ($this->title) {
            return $this->company ? "{$this->title} at {$this->company}" : $this->title;
        }
        return $this->company ?? '';
    }

    /**
     * Check if rating is valid.
     */
    public function isValidRating(): bool
    {
        return self::validateRating($this->rating);
    }
}

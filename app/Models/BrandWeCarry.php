<?php

namespace App\Models;

use Database\Factories\BrandWeCarryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BrandWeCarry extends Model
{
    /** @use HasFactory<BrandWeCarryFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'brand_name',
        'logo',
        'website_url',
        'order',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'order' => 'integer',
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

    // ── Methods ────────────────────────────────────────────────

    /**
     * Get logo URL.
     */
    public function getLogoUrl(): ?string
    {
        return $this->logo ? asset('storage/' . $this->logo) : null;
    }

    /**
     * Check if brand has logo.
     */
    public function hasLogo(): bool
    {
        return !empty($this->logo);
    }

    /**
     * Check if brand has website URL.
     */
    public function hasWebsite(): bool
    {
        return !empty($this->website_url);
    }

    /**
     * Get brand link (href).
     */
    public function getBrandLink(): ?string
    {
        if ($this->hasWebsite()) {
            return $this->website_url;
        }
        return null;
    }

    /**
     * Check if URL is external.
     */
    public function isExternalLink(): bool
    {
        if (!$this->hasWebsite()) {
            return false;
        }
        
        return strpos($this->website_url, 'http') === 0;
    }
}

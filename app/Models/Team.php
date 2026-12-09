<?php

namespace App\Models;

use Database\Factories\TeamFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Team extends Model
{
    /** @use HasFactory<TeamFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'full_name',
        'position',
        'bio',
        'email',
        'phone',
        'photo',
        'social_links',
        'order',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'social_links' => 'array',
            'order'        => 'integer',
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
     * Get photo URL.
     */
    public function getPhotoUrl(): ?string
    {
        return $this->photo ? asset('storage/' . $this->photo) : null;
    }

    /**
     * Get social links array.
     */
    public function getSocialLinks(): array
    {
        return $this->social_links ?? [];
    }

    /**
     * Get specific social link.
     */
    public function getSocialLink(string $platform): ?string
    {
        return $this->getSocialLinks()[$platform] ?? null;
    }

    /**
     * Set social links.
     */
    public function setSocialLinks(array $links): self
    {
        $this->social_links = array_filter($links);
        return $this;
    }

    /**
     * Check if team member has a specific social link.
     */
    public function hasSocialLink(string $platform): bool
    {
        return !empty($this->getSocialLink($platform));
    }

    /**
     * Get available social links for display.
     */
    public function getAvailableSocialLinks(): array
    {
        $links = [];
        $platforms = ['facebook', 'twitter', 'linkedin', 'instagram'];
        
        foreach ($platforms as $platform) {
            if ($this->hasSocialLink($platform)) {
                $links[$platform] = $this->getSocialLink($platform);
            }
        }
        
        return $links;
    }
}

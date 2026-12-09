<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewsletterSubscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'email',
        'status',
        'subscribed_at',
    ];

    protected function casts(): array
    {
        return [
            'subscribed_at' => 'datetime',
        ];
    }

    // ── Scopes ─────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }

    public function scopeSearch($query, $search)
    {
        return $query->where('email', 'like', "%{$search}%");
    }

    public function scopeNewest($query)
    {
        return $query->orderBy('subscribed_at', 'desc');
    }

    public function scopeOldest($query)
    {
        return $query->orderBy('subscribed_at', 'asc');
    }

    // ── Methods ────────────────────────────────────────────────

    /**
     * Mark as active.
     */
    public function markAsActive(): void
    {
        $this->update(['status' => 'active']);
    }

    /**
     * Mark as inactive.
     */
    public function markAsInactive(): void
    {
        $this->update(['status' => 'inactive']);
    }

    /**
     * Toggle status.
     */
    public function toggleStatus(): void
    {
        $this->update(['status' => $this->status === 'active' ? 'inactive' : 'active']);
    }

    /**
     * Check if active.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Check if inactive.
     */
    public function isInactive(): bool
    {
        return $this->status === 'inactive';
    }

    /**
     * Get status badge HTML.
     */
    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'active' => '<span class="badge bg-success">Active</span>',
            'inactive' => '<span class="badge bg-secondary">Inactive</span>',
            default => '<span class="badge bg-secondary">Unknown</span>',
        };
    }
}

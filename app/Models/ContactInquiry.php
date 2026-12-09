<?php

namespace App\Models;

use Database\Factories\ContactInquiryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContactInquiry extends Model
{
    /** @use HasFactory<ContactInquiryFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'first_name',
        'last_name',
        'phone',
        'email',
        'company',
        'message',
        'attachment',
        'ip_address',
        'terms_agreed',
        'status',
        'email_subscribed',
    ];

    protected function casts(): array
    {
        return [
            'terms_agreed' => 'boolean',
            'email_subscribed' => 'boolean',
        ];
    }

    // ── Scopes ─────────────────────────────────────────────────

    public function scopeUnread($query)
    {
        return $query->where('status', 'unread');
    }

    public function scopeRead($query)
    {
        return $query->where('status', 'read');
    }

    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }

    public function scopeResolved($query)
    {
        return $query->where('status', 'resolved');
    }

    public function scopeSearch($query, $search)
    {
        return $query->where('first_name', 'like', "%{$search}%")
                     ->orWhere('last_name', 'like', "%{$search}%")
                     ->orWhere('email', 'like', "%{$search}%")
                     ->orWhere('phone', 'like', "%{$search}%")
                     ->orWhere('company', 'like', "%{$search}%")
                     ->orWhere('message', 'like', "%{$search}%");
    }

    // ── Methods ────────────────────────────────────────────────

    /**
     * Get full name.
     */
    public function getFullName(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    /**
     * Get full name or email.
     */
    public function getDisplayName(): string
    {
        return $this->getFullName() ?: $this->email;
    }

    /**
     * Mark as read.
     */
    public function markAsRead(): void
    {
        $this->update(['status' => 'read']);
    }

    /**
     * Mark as unread.
     */
    public function markAsUnread(): void
    {
        $this->update(['status' => 'unread']);
    }

    /**
     * Mark as resolved.
     */
    public function markAsResolved(): void
    {
        $this->update(['status' => 'resolved']);
    }

    /**
     * Mark as open.
     */
    public function markAsOpen(): void
    {
        $this->update(['status' => 'open']);
    }

    /**
     * Check if read.
     */
    public function isRead(): bool
    {
        return $this->status === 'read';
    }

    /**
     * Check if unread.
     */
    public function isUnread(): bool
    {
        return $this->status === 'unread';
    }

    /**
     * Check if resolved.
     */
    public function isResolved(): bool
    {
        return $this->status === 'resolved';
    }

    /**
     * Check if open.
     */
    public function isOpen(): bool
    {
        return $this->status === 'open';
    }
}

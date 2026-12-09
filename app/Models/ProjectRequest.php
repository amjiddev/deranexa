<?php

namespace App\Models;

use Database\Factories\ProjectRequestFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectRequest extends Model
{
    /** @use HasFactory<ProjectRequestFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'contact_person',
        'email',
        'phone',
        'company',
        'company_name',
        'project_description',
        'project_type',
        'budget_range',
        'timeline',
        'file_attachment',
        'status',
        'ip_address',
        'seen_at',
    ];

    // ── Scopes ─────────────────────────────────────────────────

    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }

    public function scopeInReview($query)
    {
        return $query->where('status', 'in_review');
    }

    public function scopeQuoted($query)
    {
        return $query->where('status', 'quoted');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopeSearch($query, $search)
    {
        return $query->where('name', 'like', "%{$search}%")
                     ->orWhere('email', 'like', "%{$search}%")
                     ->orWhere('company', 'like', "%{$search}%")
                     ->orWhere('project_description', 'like', "%{$search}%");
    }

    // ── Methods ────────────────────────────────────────────────

    /**
     * Get attachment URL.
     */
    public function getAttachmentUrl(): ?string
    {
        return $this->file_attachment ? asset('storage/' . $this->file_attachment) : null;
    }

    /**
     * Get attachment filename.
     */
    public function getAttachmentFileName(): ?string
    {
        return $this->file_attachment ? basename($this->file_attachment) : null;
    }

    /**
     * Check if has attachment.
     */
    public function hasAttachment(): bool
    {
        return !empty($this->file_attachment);
    }

    /**
     * Get attachment file size in MB.
     */
    public function getAttachmentSizeInMb(): ?float
    {
        if (!$this->hasAttachment()) {
            return null;
        }

        $path = storage_path('app/public/' . $this->file_attachment);

        if (file_exists($path)) {
            return round(filesize($path) / 1024 / 1024, 2);
        }

        return null;
    }

    /**
     * Mark as in review.
     */
    public function markAsInReview(): void
    {
        $this->update(['status' => 'in_review']);
    }

    /**
     * Mark as seen.
     */
    public function markAsSeen(): void
    {
        if (!$this->seen_at) {
            $this->update(['seen_at' => now()]);
        }
    }

    /**
     * Check if seen.
     */
    public function isSeen(): bool
    {
        return !is_null($this->seen_at);
    }

    /**
     * Check if unseen.
     */
    public function isUnseen(): bool
    {
        return is_null($this->seen_at);
    }

    /**
     * Mark as quoted.
     */
    public function markAsQuoted(): void
    {
        $this->update(['status' => 'quoted']);
    }

    /**
     * Mark as rejected.
     */
    public function markAsRejected(): void
    {
        $this->update(['status' => 'rejected']);
    }

    /**
     * Check if open.
     */
    public function isOpen(): bool
    {
        return $this->status === 'open';
    }

    /**
     * Check if in review.
     */
    public function isInReview(): bool
    {
        return $this->status === 'in_review';
    }

    /**
     * Check if quoted.
     */
    public function isQuoted(): bool
    {
        return $this->status === 'quoted';
    }

    /**
     * Check if rejected.
     */
    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }
}

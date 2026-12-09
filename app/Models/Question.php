<?php

namespace App\Models;

use Database\Factories\QuestionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Question extends Model
{
    /** @use HasFactory<QuestionFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'question',
        'status',
        'seen_at',
    ];

    protected $casts = [
        'seen_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ── Scopes ─────────────────────────────────────────────────

    public function scopeUnanswered($query)
    {
        return $query->where('status', 'unanswered');
    }

    public function scopeAnswered($query)
    {
        return $query->where('status', 'answered');
    }

    public function scopeSearch($query, $search)
    {
        return $query->where('name', 'like', "%{$search}%")
                     ->orWhere('email', 'like', "%{$search}%")
                     ->orWhere('question', 'like', "%{$search}%");
    }

    // ── Methods ────────────────────────────────────────────────

    /**
     * Mark as answered.
     */
    public function markAsAnswered(): void
    {
        $this->update(['status' => 'answered']);
    }

    /**
     * Mark as unanswered.
     */
    public function markAsUnanswered(): void
    {
        $this->update(['status' => 'unanswered']);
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
     * Check if answered.
     */
    public function isAnswered(): bool
    {
        return $this->status === 'answered';
    }

    /**
     * Check if unanswered.
     */
    public function isUnanswered(): bool
    {
        return $this->status === 'unanswered';
    }

    /**
     * Check if seen.
     */
    public function isSeen(): bool
    {
        return $this->seen_at !== null;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    use HasFactory;

    protected $fillable = [
        'question',
        'answer',
        'order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'order' => 'integer',
        ];
    }

    // ── Scopes ─────────────────────────────────────────────────

    /**
     * Scope to only active FAQs.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to order by the order field.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc')->orderBy('created_at', 'asc');
    }

    // ── Methods ────────────────────────────────────────────────

    /**
     * Toggle active status.
     */
    public function toggleActive(): void
    {
        $this->update(['is_active' => !$this->is_active]);
    }

    /**
     * Get truncated answer for preview.
     */
    public function getTruncatedAnswerAttribute(): string
    {
        return \Illuminate\Support\Str::limit(strip_tags($this->answer), 100);
    }

    public function getSanitizedAnswerAttribute(): string
    {
        return \App\Support\HtmlSanitizer::sanitize($this->answer);
    }
}

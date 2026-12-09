<?php

namespace App\Models;

use Database\Factories\KpiSectionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class KpiSection extends Model
{
    /** @use HasFactory<KpiSectionFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'count',
        'icon',
        'show_on_landing',
        'order',
    ];

    protected function casts(): array
    {
        return [
            'show_on_landing' => 'boolean',
            'order'           => 'integer',
        ];
    }

    // ── Scopes ─────────────────────────────────────────────────

    public function scopeOnLanding($query)
    {
        return $query->where('show_on_landing', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    // ── Methods ────────────────────────────────────────────────

    /**
     * Get KPI count formatted with commas (preserves suffix).
     */
    public function getFormattedCount(): string
    {
        // Extract any non-numeric suffix (like +, %, K, M, etc.)
        preg_match('/^([0-9.,]*)(.*)$/', trim((string)$this->count), $matches);
        $number = $matches[1] ?? $this->count;
        $suffix = $matches[2] ?? '';
        
        // Format the numeric part
        $numericPart = str_replace(',', '', $number);
        if (is_numeric($numericPart)) {
            $formatted = number_format((float)$numericPart);
        } else {
            $formatted = $number;
        }
        
        return $formatted . $suffix;
    }

    /**
     * Get KPI count with optional suffix.
     */
    public function getCountWithSuffix(string $suffix = ''): string
    {
        return $this->getFormattedCount() . $suffix;
    }

    /**
     * Check if KPI has a valid icon.
     */
    public function hasIcon(): bool
    {
        return !empty($this->icon);
    }

    /**
     * Get icon HTML.
     */
    public function getIconHtml(): string
    {
        if ($this->hasIcon()) {
            return sprintf('<i class="fas %s"></i>', $this->icon);
        }
        return '';
    }

    /**
     * Check if should display on landing.
     */
    public function shouldShowOnLanding(): bool
    {
        return (bool)$this->show_on_landing;
    }
}

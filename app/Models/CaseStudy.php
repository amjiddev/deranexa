<?php

namespace App\Models;

use App\Support\LlmsContentGenerator;
use Database\Factories\CaseStudyFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class CaseStudy extends Model
{
    /** @use HasFactory<CaseStudyFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'industry',
        'description',
        'content',
        'thumbnail',
        'background_image',
        'background_mobile_image',
        'meta_title',
        'meta_description',
        'file_download',
        'download_count',
        'website_url',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'download_count' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saved(fn () => LlmsContentGenerator::clearCache());
        static::deleted(fn () => LlmsContentGenerator::clearCache());
    }

    // ── Relationships ──────────────────────────────────────────

    public function downloads(): HasMany
    {
        return $this->hasMany(CaseStudyDownload::class);
    }

    // ── Scopes ─────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeByIndustry($query, $industry)
    {
        return $query->where('industry', $industry);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where('title', 'like', "%{$search}%")
                     ->orWhere('description', 'like', "%{$search}%")
                     ->orWhere('industry', 'like', "%{$search}%");
    }

    // ── Mutators ────────────────────────────────────────────────

    /**
     * Automatically generate slug from title if not provided.
     */
    public function setTitleAttribute($value)
    {
        $this->attributes['title'] = $value;
        
        if (!isset($this->attributes['slug']) || empty($this->attributes['slug'])) {
            $this->attributes['slug'] = Str::slug($value) . '-' . Str::random(5);
        }
    }

    // ── Methods ────────────────────────────────────────────────

    /**
     * Increment download count.
     */
    public function incrementDownloadCount(): void
    {
        $this->increment('download_count');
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
     * Get file download URL.
     */
    public function getDownloadUrl(): ?string
    {
        return $this->file_download ? asset('storage/' . $this->file_download) : null;
    }

    /**
     * Check if case study has a downloadable file.
     */
    public function hasDownloadFile(): bool
    {
        return !empty($this->file_download);
    }

    /**
     * Get download file name.
     */
    public function getDownloadFileName(): ?string
    {
        if ($this->hasDownloadFile()) {
            return basename($this->file_download);
        }

        return null;
    }

    /**
     * Get excerpt from description or content.
     */
    public function getExcerpt(int $limit = 150): string
    {
        $text = $this->description ?: strip_tags($this->content);

        return Str::limit($text, $limit);
    }

    /**
     * Get file size in MB.
     */
    public function getFileSizeInMb(): ?float
    {
        if (!$this->hasDownloadFile()) {
            return null;
        }

        $path = storage_path('app/public/' . $this->file_download);
        
        if (file_exists($path)) {
            return round(filesize($path) / 1024 / 1024, 2);
        }

        return null;
    }

    /**
     * Get download count formatted.
     */
    public function getFormattedDownloadCount(): string
    {
        return number_format($this->download_count);
    }

    /**
     * Record a download.
     */
    public function recordDownload(string $ipAddress = null, string $userAgent = null): CaseStudyDownload
    {
        return $this->downloads()->create([
            'ip_address' => $ipAddress ?? request()->ip(),
            'user_agent' => $userAgent ?? request()->header('User-Agent'),
            'downloaded_at' => now(),
        ]);
    }

    /**
     * Get unique download count (by IP address).
     */
    public function getUniqueDownloadCount(): int
    {
        return $this->downloads()
            ->distinct('ip_address')
            ->count('ip_address');
    }
}

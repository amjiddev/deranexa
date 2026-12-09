<?php

namespace App\Models;

use Database\Factories\CaseStudyDownloadFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CaseStudyDownload extends Model
{
    /** @use HasFactory<CaseStudyDownloadFactory> */
    use HasFactory;

    protected $fillable = [
        'case_study_id',
        'ip_address',
        'user_agent',
        'downloaded_at',
    ];

    protected function casts(): array
    {
        return [
            'downloaded_at' => 'datetime',
        ];
    }

    // ── Relationships ──────────────────────────────────────────

    public function caseStudy(): BelongsTo
    {
        return $this->belongsTo(CaseStudy::class);
    }

    // ── Methods ────────────────────────────────────────────────

    /**
     * Get device type from user agent.
     */
    public function getDeviceType(): string
    {
        $userAgent = $this->user_agent ?? '';

        if (preg_match('/mobile|android|phone/i', $userAgent)) {
            return 'Mobile';
        } elseif (preg_match('/tablet|ipad/i', $userAgent)) {
            return 'Tablet';
        } else {
            return 'Desktop';
        }
    }

    /**
     * Get browser name from user agent.
     */
    public function getBrowserName(): string
    {
        $userAgent = $this->user_agent ?? '';

        if (preg_match('/chrome/i', $userAgent)) {
            return 'Chrome';
        } elseif (preg_match('/firefox/i', $userAgent)) {
            return 'Firefox';
        } elseif (preg_match('/safari/i', $userAgent)) {
            return 'Safari';
        } elseif (preg_match('/edge/i', $userAgent)) {
            return 'Edge';
        } else {
            return 'Other';
        }
    }
}

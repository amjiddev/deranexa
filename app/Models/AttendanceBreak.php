<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttendanceBreak extends Model
{
    use HasFactory;

    protected $table = 'attendance_breaks';

    protected $fillable = [
        'attendance_id',
        'break_start',
        'break_end',
        'duration',
        'reason',
    ];

    protected $casts = [
        'break_start' => 'datetime',
        'break_end'   => 'datetime',
        'duration'    => 'decimal:2',
    ];

    // ── Relationships ──────────────────────────────────────────

    /**
     * Attendance record this break belongs to.
     */
    public function attendance(): BelongsTo
    {
        return $this->belongsTo(Attendance::class);
    }

    // ── Methods ────────────────────────────────────────────────

    /**
     * Check if break is ongoing.
     */
    public function isOngoing(): bool
    {
        return $this->break_end === null;
    }

    /**
     * Get duration in minutes.
     */
    public function getDurationInMinutes(): int
    {
        if (!$this->duration) {
            return 0;
        }

        return (int) ($this->duration * 60);
    }

    /**
     * Get formatted duration.
     */
    public function getFormattedDuration(): string
    {
        if (!$this->duration) {
            return '0m';
        }

        $hours = (int) $this->duration;
        $minutes = (int) (($this->duration - $hours) * 60);

        if ($hours > 0) {
            return "{$hours}h {$minutes}m";
        }

        return "{$minutes}m";
    }
}

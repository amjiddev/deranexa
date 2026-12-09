<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'date',
        'clock_in',
        'clock_out',
        'total_hours',
        'break_duration',
        'status',
        'location_in',
        'location_out',
        'ip_address_in',
        'ip_address_out',
        'device_type',
        'notes',
    ];

    protected $casts = [
        'date'           => 'date',
        'clock_in'       => 'datetime',
        'clock_out'      => 'datetime',
        'total_hours'    => 'decimal:2',
        'break_duration' => 'decimal:2',
        'location_in'    => 'array',
        'location_out'   => 'array',
    ];

    // REMOVED: Boot method causing timeout - cache invalidation disabled
    /*
    protected static function boot(): void
    {
        parent::boot();
        // Cache invalidation removed temporarily
    }
    */

    // ── Relationships ──────────────────────────────────────────

    /**
     * User who owns this attendance record.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Breaks associated with this attendance.
     */
    public function breaks(): HasMany
    {
        return $this->hasMany(AttendanceBreak::class);
    }

    // ── Scopes ─────────────────────────────────────────────────

    /**
     * Filter by date.
     */
    public function scopeForDate($query, $date)
    {
        return $query->whereDate('date', $date);
    }

    /**
     * Filter by user.
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Get today's attendance.
     */
    public function scopeToday($query)
    {
        return $query->whereDate('date', now()->toDateString());
    }

    /**
     * Get attendance between date range.
     */
    public function scopeBetweenDates($query, $startDate, $endDate)
    {
        return $query->whereBetween('date', [$startDate, $endDate]);
    }

    /**
     * Filter by status.
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope for monthly reports - with eager loading and optimizations.
     * 
     * Usage: Attendance::monthlyReport($month, $year)->get()
     */
    public function scopeMonthlyReport($query, $month, $year)
    {
        $startDate = \Carbon\Carbon::createFromDate($year, $month, 1);
        $endDate = $startDate->clone()->endOfMonth();

        return $query
            ->whereBetween('date', [$startDate, $endDate])
            ->with(['user' => fn($q) => $q->select('id', 'name', 'email')])
            ->select('id', 'user_id', 'date', 'clock_in', 'clock_out', 'total_hours', 'break_duration', 'status');
    }

    /**
     * Scope for eager loading user relationships with minimal columns.
     * 
     * Usage: Attendance::withEagerRelations()->get()
     */
    public function scopeWithEagerRelations($query)
    {
        return $query->with([
            'user' => fn($q) => $q->select('id', 'name', 'email', 'avatar'),
        ]);
    }

    /**
     * Scope for selecting only necessary columns (performance optimization).
     * 
     * Usage: Attendance::selectOptimal()->get()
     */
    public function scopeSelectOptimal($query)
    {
        return $query->select(
            'id',
            'user_id',
            'date',
            'clock_in',
            'clock_out',
            'total_hours',
            'break_duration',
            'status',
            'created_at',
            'updated_at'
        );
    }

    /**
     * Get active attendances (clocked in).
     */
    public function scopeActive($query)
    {
        return $query->whereNotNull('clock_in')->whereNull('clock_out');
    }

    /**
     * Get completed attendances (clocked out).
     */
    public function scopeCompleted($query)
    {
        return $query->whereNotNull('clock_in')->whereNotNull('clock_out');
    }

    // ── Methods ────────────────────────────────────────────────

    /**
     * Check if attendance record is clocked in.
     */
    public function isClockedIn(): bool
    {
        return $this->clock_in !== null && $this->clock_out === null;
    }

    /**
     * Check if attendance record is clocked out.
     */
    public function isClockedOut(): bool
    {
        return $this->clock_out !== null;
    }

    /**
     * Check if user is on break.
     */
    public function isOnBreak(): bool
    {
        $ongoingBreak = $this->breaks()
            ->whereNull('break_end')
            ->exists();

        return $ongoingBreak;
    }

    /**
     * Get total break duration in hours by summing all breaks.
     */
    public function getTotalBreakDuration(): float
    {
        // Sum all completed breaks for this attendance
        $totalDuration = $this->breaks()
            ->whereNotNull('break_end')
            ->sum('duration');

        return (float) ($totalDuration ?? 0);
    }

    /**
     * Calculate working hours (clock_in to clock_out minus breaks).
     */
    public function calculateWorkingHours(): float
    {
        if (!$this->clock_in || !$this->clock_out) {
            return 0;
        }

        $totalMinutes = $this->clock_in->diffInMinutes($this->clock_out);
        $breakMinutes = $this->getTotalBreakDuration() * 60;
        $workingMinutes = max(0, $totalMinutes - $breakMinutes);

        return round($workingMinutes / 60, 2);
    }

    /**
     * Get formatted current time on clock.
     */
    public function getElapsedTimeString(): string
    {
        if (!$this->clock_in) {
            return '00:00';
        }

        $now = now();
        $elapsed = $this->clock_in->diff($now);

        return sprintf(
            '%02d:%02d:%02d',
            $elapsed->h,
            $elapsed->i,
            $elapsed->s
        );
    }

    /**
     * Get user's current attendance status.
     */
    public function getStatusLabel(): string
    {
        if ($this->isOnBreak()) {
            return 'On Break';
        }

        if ($this->isClockedIn()) {
            return 'Clocked In';
        }

        if ($this->isClockedOut()) {
            return 'Clocked Out';
        }

        return match ($this->status) {
            'late'      => 'Late',
            'absent'    => 'Absent',
            'on_leave'  => 'On Leave',
            'half_day'  => 'Half Day',
            default     => 'Present',
        };
    }

    /**
     * Get status badge color.
     */
    public function getStatusColor(): string
    {
        return match ($this->status) {
            'present'   => '#34d399',
            'absent'    => '#ef4444',
            'late'      => '#f59e0b',
            'on_leave'  => '#3b82f6',
            'half_day'  => '#8b5cf6',
            default     => '#6b7280',
        };
    }

    /**
     * Start break for this attendance.
     */
    public function startBreak(string $reason = null): AttendanceBreak
    {
        return $this->breaks()->create([
            'break_start' => now(),
            'reason'      => $reason,
        ]);
    }

    /**
     * End ongoing break.
     */
    public function endBreak(): ?AttendanceBreak
    {
        $break = $this->breaks()
            ->whereNull('break_end')
            ->first();

        if ($break) {
            // Calculate duration in minutes, then convert to hours (with decimals)
            $durationInMinutes = $break->break_start->diffInMinutes(now());
            $durationInHours = $durationInMinutes / 60;

            $break->update([
                'break_end' => now(),
                'duration'  => round($durationInHours, 2),
            ]);

            // Update attendance record with recalculated break duration
            $this->updateCalculatedFields();
        }

        return $break;
    }

    /**
     * Update calculated fields and status.
     */
    public function updateCalculatedFields(): void
    {
        $this->total_hours = $this->calculateWorkingHours();
        $this->break_duration = $this->getTotalBreakDuration();

        // Auto-update status if needed
        if ($this->clock_in && !$this->clock_out) {
            $this->status = 'present';
        } elseif ($this->clock_in && $this->clock_out) {
            // Check if late (more than 30 mins late)
            if ($this->clock_in->diffInMinutes(now()->startOfDay()) > 30) {
                $this->status = 'late';
            } else {
                $this->status = 'present';
            }
        }

        $this->save();
    }
}

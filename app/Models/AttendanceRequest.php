<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttendanceRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'approver_id',
        'attendance_date',
        'current_clock_in',
        'current_clock_out',
        'requested_clock_in',
        'requested_clock_out',
        'type',
        'reason',
        'status',
        'approver_comment',
        'approved_at',
    ];

    protected $casts = [
        'attendance_date'     => 'date',
        'current_clock_in'    => 'datetime',
        'current_clock_out'   => 'datetime',
        'requested_clock_in'  => 'datetime',
        'requested_clock_out' => 'datetime',
        'approved_at'         => 'datetime',
    ];

    // ── Relationships ──────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approver_id');
    }

    // ── Scopes ─────────────────────────────────────────────────

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeForApprover($query, $userId)
    {
        return $query->where('approver_id', $userId);
    }

    // ── Methods ────────────────────────────────────────────────

    /**
     * Approve the request.
     */
    public function approve($approverId, $comment = null): bool
    {
        $this->update([
            'status'            => 'approved',
            'approver_id'       => $approverId,
            'approver_comment'  => $comment,
            'approved_at'       => now(),
        ]);

        // Apply changes to attendance record
        if ($this->type === 'clock_in' || $this->type === 'both') {
            Attendance::updateOrCreate(
                ['user_id' => $this->user_id, 'date' => $this->attendance_date],
                ['clock_in' => $this->requested_clock_in]
            );
        }

        if ($this->type === 'clock_out' || $this->type === 'both') {
            Attendance::updateOrCreate(
                ['user_id' => $this->user_id, 'date' => $this->attendance_date],
                ['clock_out' => $this->requested_clock_out]
            );
        }

        return true;
    }

    /**
     * Reject the request.
     */
    public function reject($approverId, $comment = null): bool
    {
        $this->update([
            'status'           => 'rejected',
            'approver_id'      => $approverId,
            'approver_comment' => $comment,
            'approved_at'      => now(),
        ]);

        return true;
    }

    /**
     * Get status badge color.
     */
    public function getStatusColor(): string
    {
        return match($this->status) {
            'pending'  => '#f59e0b',
            'approved' => '#10b981',
            'rejected' => '#ef4444',
            default    => '#6b7280',
        };
    }

    /**
     * Get type label.
     */
    public function getTypeLabel(): string
    {
        return match($this->type) {
            'clock_in'  => 'Clock In',
            'clock_out' => 'Clock Out',
            'both'      => 'Clock In & Out',
            default     => 'Unknown',
        };
    }
}

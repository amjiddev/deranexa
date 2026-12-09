<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaveRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'approver_id',
        'start_date',
        'end_date',
        'type',
        'reason',
        'days_requested',
        'status',
        'approver_comment',
        'approved_at',
        'attachment_path',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'approved_at' => 'datetime',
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

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeInDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('start_date', [$startDate, $endDate])
                     ->orWhereBetween('end_date', [$startDate, $endDate])
                     ->orWhere(function ($q) use ($startDate, $endDate) {
                         $q->where('start_date', '<=', $startDate)
                           ->where('end_date', '>=', $endDate);
                     });
    }

    // ── Methods ────────────────────────────────────────────────

    /**
     * Approve the leave request.
     */
    public function approve($approverId, $comment = null): bool
    {
        $this->update([
            'status' => 'approved',
            'approver_id' => $approverId,
            'approver_comment' => $comment,
            'approved_at' => now(),
        ]);

        // Update leave balance
        $this->updateLeaveBalance();

        return true;
    }

    /**
     * Reject the leave request.
     */
    public function reject($approverId, $comment = null): bool
    {
        $this->update([
            'status' => 'rejected',
            'approver_id' => $approverId,
            'approver_comment' => $comment,
            'approved_at' => now(),
        ]);

        return true;
    }

    /**
     * Update leave balance when request is approved.
     */
    private function updateLeaveBalance(): void
    {
        $balance = LeaveBalance::firstOrCreate(
            ['user_id' => $this->user_id, 'year' => now()->year],
            ['annual_balance' => 20, 'sick_balance' => 10, 'personal_balance' => 5]
        );

        match ($this->type) {
            'annual' => $balance->increment('annual_used', $this->days_requested),
            'sick' => $balance->increment('sick_used', $this->days_requested),
            'personal' => $balance->increment('personal_used', $this->days_requested),
            default => null,
        };
    }

    /**
     * Get status badge color.
     */
    public function getStatusColor(): string
    {
        return match($this->status) {
            'pending' => '#f59e0b',
            'approved' => '#10b981',
            'rejected' => '#ef4444',
            'cancelled' => '#6b7280',
            default => '#6b7280',
        };
    }

    /**
     * Get type label.
     */
    public function getTypeLabel(): string
    {
        return match($this->type) {
            'annual' => 'Annual Leave',
            'sick' => 'Sick Leave',
            'personal' => 'Personal Leave',
            'public_holiday' => 'Public Holiday',
            'other' => 'Other Leave',
            default => 'Unknown',
        };
    }

    /**
     * Get duration in days.
     */
    public function getDuration(): int
    {
        return $this->start_date->diffInDays($this->end_date) + 1;
    }

    /**
     * Check if leave overlaps with another leave.
     */
    public function hasOverlap(): bool
    {
        return self::where('user_id', $this->user_id)
            ->where('status', 'approved')
            ->where('id', '!=', $this->id)
            ->inDateRange($this->start_date, $this->end_date)
            ->exists();
    }
}

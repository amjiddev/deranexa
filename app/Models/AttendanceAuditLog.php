<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttendanceAuditLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'performed_by_id',
        'action',
        'entity_type',
        'entity_id',
        'old_values',
        'new_values',
        'notes',
        'ip_address',
        'user_agent',
        'device_type',
        'flagged_as_suspicious',
        'suspicious_reason',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
        'flagged_as_suspicious' => 'boolean',
    ];

    // ── Relationships ──────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function performedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'performed_by_id');
    }

    // ── Scopes ─────────────────────────────────────────────────

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByAction($query, $action)
    {
        return $query->where('action', $action);
    }

    public function scopeSuspicious($query)
    {
        return $query->where('flagged_as_suspicious', true);
    }

    public function scopeInDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }

    // ── Static Methods ─────────────────────────────────────────

    /**
     * Log an action.
     */
    public static function log(
        $userId,
        $action,
        $entityType = null,
        $entityId = null,
        $oldValues = null,
        $newValues = null,
        $notes = null,
        $isSuspicious = false,
        $suspiciousReason = null
    ): self {
        return self::create([
            'user_id' => $userId,
            'performed_by_id' => auth()->id(),
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'notes' => $notes,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'device_type' => self::detectDeviceType(),
            'flagged_as_suspicious' => $isSuspicious,
            'suspicious_reason' => $suspiciousReason,
        ]);
    }

    /**
     * Detect device type from user agent.
     */
    public static function detectDeviceType(): string
    {
        $agent = request()->userAgent();
        
        if (str_contains($agent, 'Mobile')) {
            return 'mobile';
        } elseif (str_contains($agent, 'Tablet')) {
            return 'tablet';
        } else {
            return 'web';
        }
    }

    /**
     * Get action label.
     */
    public function getActionLabel(): string
    {
        return match($this->action) {
            'clock_in' => 'Clock In',
            'clock_out' => 'Clock Out',
            'break_start' => 'Break Start',
            'break_end' => 'Break End',
            'correction' => 'Correction Request',
            'approval' => 'Request Approval',
            'rejection' => 'Request Rejection',
            'leave_request' => 'Leave Request',
            'leave_approval' => 'Leave Approval',
            'setting_change' => 'Settings Changed',
            default => ucfirst($this->action),
        };
    }

    /**
     * Get summary of changes.
     */
    public function getSummary(): string
    {
        if (!$this->old_values || !$this->new_values) {
            return $this->notes ?? $this->getActionLabel();
        }

        $changes = [];
        foreach ($this->new_values as $key => $value) {
            $oldValue = $this->old_values[$key] ?? null;
            if ($oldValue !== $value) {
                $changes[] = "{$key}: {$oldValue} → {$value}";
            }
        }

        return implode(', ', $changes) ?: $this->getActionLabel();
    }
}

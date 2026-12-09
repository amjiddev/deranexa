<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttendanceNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'title',
        'message',
        'data',
        'read',
        'read_at',
        'action_url',
    ];

    protected $casts = [
        'data'    => 'array',
        'read'    => 'boolean',
        'read_at' => 'datetime',
    ];

    // ── Relationships ──────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // ── Scopes ─────────────────────────────────────────────────

    public function scopeUnread($query)
    {
        return $query->where('read', false);
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    // ── Methods ────────────────────────────────────────────────

    /**
     * Mark as read.
     */
    public function markAsRead(): void
    {
        if (!$this->read) {
            $this->update([
                'read'    => true,
                'read_at' => now(),
            ]);
        }
    }

    /**
     * Create notification.
     */
    public static function notify($userId, $type, $title, $message, $data = null, $actionUrl = null)
    {
        return self::create([
            'user_id'    => $userId,
            'type'       => $type,
            'title'      => $title,
            'message'    => $message,
            'data'       => $data,
            'action_url' => $actionUrl,
        ]);
    }

    /**
     * Get type badge color.
     */
    public function getTypeColor(): string
    {
        return match($this->type) {
            'late_arrival'  => '#f59e0b',
            'forgot_clockout' => '#ef4444',
            'overtime'      => '#8b5cf6',
            'reminder'      => '#3b82f6',
            'approval'      => '#10b981',
            'rejection'     => '#ef4444',
            'info'          => '#6b7280',
            default         => '#6b7280',
        };
    }
}

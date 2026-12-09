<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttendanceHoliday extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'name',
        'type',
        'description',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    /**
     * Get holidays for a date range.
     */
    public static function forDateRange($startDate, $endDate)
    {
        return self::whereBetween('date', [$startDate, $endDate])
            ->orderBy('date')
            ->get();
    }

    /**
     * Check if a date is a holiday.
     */
    public static function isHoliday($date)
    {
        return self::whereDate('date', $date)->exists();
    }

    /**
     * Get type badge color.
     */
    public function getTypeColor(): string
    {
        return match($this->type) {
            'national'  => '#ef4444',
            'company'   => '#3b82f6',
            'regional'  => '#8b5cf6',
            default     => '#6b7280',
        };
    }
}

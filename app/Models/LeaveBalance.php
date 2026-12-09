<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaveBalance extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'annual_balance',
        'annual_used',
        'annual_carried_over',
        'sick_balance',
        'sick_used',
        'personal_balance',
        'personal_used',
        'year',
    ];

    // ── Relationships ──────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // ── Accessors ──────────────────────────────────────────────

    /**
     * Get available annual leave.
     */
    public function getAvailableAnnualLeave(): int
    {
        return $this->annual_balance + $this->annual_carried_over - $this->annual_used;
    }

    /**
     * Get available sick leave.
     */
    public function getAvailableSickLeave(): int
    {
        return $this->sick_balance - $this->sick_used;
    }

    /**
     * Get available personal leave.
     */
    public function getAvailablePersonalLeave(): int
    {
        return $this->personal_balance - $this->personal_used;
    }

    /**
     * Get total available leave.
     */
    public function getTotalAvailableLeave(): int
    {
        return $this->getAvailableAnnualLeave() + 
               $this->getAvailableSickLeave() + 
               $this->getAvailablePersonalLeave();
    }

    /**
     * Get leave utilization percentage.
     */
    public function getUtilizationPercentage(): float
    {
        $total = $this->annual_balance + $this->sick_balance + $this->personal_balance + $this->annual_carried_over;
        
        if ($total === 0) {
            return 0;
        }

        $used = $this->annual_used + $this->sick_used + $this->personal_used;
        
        return round(($used / $total) * 100, 2);
    }

    /**
     * Get leave status array.
     */
    public function getBalanceArray(): array
    {
        return [
            'annual' => [
                'total' => $this->annual_balance + $this->annual_carried_over,
                'used' => $this->annual_used,
                'available' => $this->getAvailableAnnualLeave(),
                'carried_over' => $this->annual_carried_over,
            ],
            'sick' => [
                'total' => $this->sick_balance,
                'used' => $this->sick_used,
                'available' => $this->getAvailableSickLeave(),
            ],
            'personal' => [
                'total' => $this->personal_balance,
                'used' => $this->personal_used,
                'available' => $this->getAvailablePersonalLeave(),
            ],
        ];
    }
}

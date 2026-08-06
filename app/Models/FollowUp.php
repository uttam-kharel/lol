<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class FollowUp extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'due_date' => 'date',
        'completed_at' => 'datetime',
    ];

    public const STATUS_PENDING = 'Pending';
    public const STATUS_COMPLETED = 'Completed';
    public const STATUS_CANCELLED = 'Cancelled';

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', self::STATUS_PENDING)->whereDate('due_date', '<', today());
    }

    public function scopeDueToday($query)
    {
        return $query->where('status', self::STATUS_PENDING)->whereDate('due_date', today());
    }

    /**
     * Days overdue (0 if not yet due). For pending follow-ups only.
     */
    public function daysOverdue(): int
    {
        if ($this->status !== self::STATUS_PENDING) {
            return 0;
        }

        return max(0, (int) today()->diffInDays($this->due_date, false) * -1);
    }
}

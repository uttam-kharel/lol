<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Appointment extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'appointment_date' => 'date',
        'duration_minutes' => 'integer',
        'token_no' => 'integer',
    ];

    public const STATUS_BOOKED = 'Booked';
    public const STATUS_ARRIVED = 'Arrived';
    public const STATUS_IN_CONSULT = 'In Consultation';
    public const STATUS_COMPLETED = 'Completed';
    public const STATUS_CANCELLED = 'Cancelled';
    public const STATUS_NO_SHOW = 'No Show';

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function followUp()
    {
        return $this->hasOne(FollowUp::class);
    }

    public function scopeForDate($query, $date)
    {
        return $query->whereDate('appointment_date', $date);
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', [
            self::STATUS_BOOKED,
            self::STATUS_ARRIVED,
            self::STATUS_IN_CONSULT,
        ]);
    }

    /**
     * The token slot label, e.g. "09:00 – 09:15".
     */
    public function slotLabel(): string
    {
        $end = \Carbon\Carbon::parse($this->start_time)
            ->addMinutes($this->duration_minutes)
            ->format('H:i');

        return substr($this->start_time, 0, 5) . ' – ' . $end;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Doctor extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'consultation_fee' => 'float',
        'slot_minutes' => 'integer',
        'work_days' => 'array',
        'active' => 'boolean',
    ];

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function followUps()
    {
        return $this->hasMany(FollowUp::class);
    }

    /**
     * Human-readable working day labels, e.g. "Mon-Fri".
     */
    public function workingDaysLabel(): string
    {
        $days = collect($this->work_days ?? [])->sort()->map(function ($d) {
            return ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'][(int) $d - 1] ?? '?';
        });

        return $days->isEmpty() ? 'All days' : $days->implode(', ');
    }
}

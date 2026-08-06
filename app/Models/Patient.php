<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Patient extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'dob' => 'date',
        'dob_ad' => 'date',
        'is_real_dob' => 'boolean',
    ];

    public function labOrders()
    {
        return $this->hasMany(LabOrder::class);
    }

    public function followUps()
    {
        return $this->hasMany(FollowUp::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Sample extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'collected_at' => 'datetime',
        'is_stat' => 'boolean',
    ];

    public function labOrder()
    {
        return $this->belongsTo(LabOrder::class);
    }

    public function test()
    {
        return $this->belongsTo(Test::class);
    }

    public function collectedBy()
    {
        return $this->belongsTo(User::class, 'collected_by');
    }

    public function findings()
    {
        return $this->hasMany(Finding::class);
    }

    public function verifications()
    {
        return $this->hasMany(Verification::class);
    }
}

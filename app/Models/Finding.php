<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Finding extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'entered_at' => 'datetime',
        'normal_low' => 'float',
        'normal_high' => 'float',
        'critical_low' => 'float',
        'critical_high' => 'float',
        'abnormal' => 'boolean',
        'delta_deviation_value' => 'float',
        'delta_previous' => 'array',
    ];

    public function referenceRange()
    {
        return $this->belongsTo(ReferenceRange::class, 'reference_range_id');
    }

    public function sample()
    {
        return $this->belongsTo(Sample::class);
    }

    public function parameter()
    {
        return $this->belongsTo(TestParameter::class, 'test_parameter_id');
    }

    public function enteredBy()
    {
        return $this->belongsTo(User::class, 'entered_by');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Gender/age-specific normal & critical reference range for a test parameter.
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class ReferenceRange extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'normal_low'    => 'float',
        'normal_high'   => 'float',
        'critical_low'  => 'float',
        'critical_high' => 'float',
        'active'        => 'boolean',
    ];

    public function parameter()
    {
        return $this->belongsTo(TestParameter::class, 'test_parameter_id');
    }

}

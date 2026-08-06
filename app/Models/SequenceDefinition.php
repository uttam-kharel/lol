<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Defines an automatic running-number sequence (e.g. lab order numbers).
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class SequenceDefinition extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function department()
    {
        return $this->belongsTo(TestDepartment::class, 'department_id');
    }
}

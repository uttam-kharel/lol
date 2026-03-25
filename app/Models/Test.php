<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Test extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function group()
    {
        return $this->belongsTo(TestGroup::class, 'group_id');
    }

    public function department()
    {
        return $this->belongsTo(TestDepartment::class, 'department_id');
    }

    public function parameters()
    {
        return $this->hasMany(TestParameter::class)->orderBy('order_index');
    }
}

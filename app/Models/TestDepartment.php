<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class TestDepartment extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function tests()
    {
        return $this->hasMany(Test::class, 'department_id');
    }
}

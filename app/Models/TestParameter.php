<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class TestParameter extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function test()
    {
        return $this->belongsTo(Test::class);
    }

    public function referenceRanges()
    {
        return $this->hasMany(ReferenceRange::class)->orderBy('gender')->orderBy('age_from');
    }

    public function findings()
    {
        return $this->hasMany(Finding::class);
    }
}

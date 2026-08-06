<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class LabOrder extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'bill_date' => 'datetime',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function samples()
    {
        return $this->hasMany(Sample::class);
    }

    public function dispatches()
    {
        return $this->hasMany(Dispatch::class);
    }

    /**
     * The bill's total amount — the sum of every ordered test's default price.
     * This is the amount charged regardless of payment status; `paid_amount`
     * only holds a value once a payment completes.
     */
    public function getAmountAttribute(): float
    {
        return (float) $this->samples->sum(fn ($s) => $s->test->default_price ?? 0);
    }
}

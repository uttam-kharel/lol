<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Generic dictionary model backing the Investigation → Setup tables.
 *
 * The concrete table is resolved per-entity via setTable() from the
 * LabSetupRegistry (see app/Services/LabSetupRegistry.php), so we don't need
 * one model class per dictionary table.
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class LabSetupItem extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'active' => 'boolean',
        'display_order' => 'integer',
    ];
}

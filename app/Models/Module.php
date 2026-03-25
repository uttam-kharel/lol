<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    use HasFactory;
    
    // We are using a string ID for module like 'investigation', 'settings'
    public $incrementing = false;
    protected $keyType = 'string';
    
    protected $guarded = [];

    public function navigationItems()
    {
        return $this->hasMany(NavigationItem::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'active',
    ];

    // Category → Items
    public function items()
    {
        return $this->belongsToMany(Item::class, 'category__items');
    }
}

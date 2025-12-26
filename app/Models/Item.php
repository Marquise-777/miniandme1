<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = [
        'item_name',
        'item_description',
        'item_image',
        'active',
    ];

    // Item → Variants
    public function variants()
    {
        return $this->hasMany(Item_Variant::class);
    }

    // Item → Categories (Many-to-Many)
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'category__items');
    }
}

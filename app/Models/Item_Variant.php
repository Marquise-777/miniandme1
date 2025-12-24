<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item_Variant extends Model
{
    protected $fillable = [
        'item_id',
        'sku',
        'price',
        'stock',
        'active',
    ];

    // Variant → Item
    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    // Variant → Sizes (Many-to-Many)
    public function sizes()
    {
        return $this->belongsToMany(Size::class);
    }

    // Variant → Colors (Many-to-Many)
    public function colors()
    {
        return $this->belongsToMany(Color::class);
    }

    // Variant → Order Items
    public function orderItems()
    {
        return $this->hasMany(Order_Item::class);
    }
}

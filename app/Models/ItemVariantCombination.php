<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemVariantCombination extends Model
{
    protected $fillable = [
        'item_variant_id',
        'size_id',
        'color_id',
        'sku',
        'price',
        'stock',
        'is_active',
    ];

    public function variant()
    {
        return $this->belongsTo(ItemVariant::class, 'item_variant_id');
    }

    public function size()
    {
        return $this->belongsTo(Size::class);
    }

    public function color()
    {
        return $this->belongsTo(Color::class);
    }
}

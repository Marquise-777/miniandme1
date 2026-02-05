<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'item_variant_combination_id',
        'sku',
        'price',
        'quantity',
        'subtotal',
        'order_item_status',
    ];

    // Order Item → Order
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function combination()
    {
        return $this->belongsTo(ItemVariantCombination::class, 'item_variant_combination_id');
    }
    protected static function booted()
    {
        static::creating(function ($item) {

            // If already set (from form), do nothing
            if ($item->price && $item->subtotal) {
                return;
            }

            if (! $item->item_variant_combination_id) {
                return;
            }

            $combo = \App\Models\ItemVariantCombination::find(
                $item->item_variant_combination_id
            );

            if (! $combo) {
                throw new \Exception('Invalid variant combination.');
            }

            $item->sku = $combo->sku;
            $item->price = $combo->price;
            $item->subtotal = $combo->price * $item->quantity;
        });
    }
}

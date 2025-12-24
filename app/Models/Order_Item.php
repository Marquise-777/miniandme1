<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order_Item extends Model
{
    protected $fillable = [
        'order_id',
        'item_variant_id',
        'quantity',
        'rate',
        'total',
        'order_item_status',
    ];

    // Order Item → Order
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Order Item → Variant
    public function itemVariant()
    {
        return $this->belongsTo(Item_Variant::class);
    }
}

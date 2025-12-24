<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_date',
        'client_name',
        'client_contact',
        'sub_total',
        'vat',
        'discount',
        'grand_total',
        'paid',
        'due',
        'payment_type',
        'payment_status',
        'payment_place',
        'gstn',
        'order_status',
        'user_id',
    ];

    protected $casts = [
        'order_date' => 'date',
    ];

    // Order → Items
    public function items()
    {
        return $this->hasMany(Order_Item::class);
    }

    // Order → User (Cashier/Admin)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Color extends Model
{
    protected $fillable = [
        'name',
        'hex_code',
    ];

    // Color → Variants
    public function itemVariants()
    {
        return $this->belongsToMany(Item_Variant::class);
    }
}

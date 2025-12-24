<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Size extends Model
{
     protected $fillable = ['name'];

    // Size → Variants
    public function itemVariants()
    {
        return $this->belongsToMany(Item_Variant::class);
    }
}

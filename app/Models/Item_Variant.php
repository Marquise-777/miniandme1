<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;


class Item_Variant extends Model
{
    protected $fillable = [
        'item_id',
        'sku',
        'price',
        'stock',
        'active',
    ];


// Check if a combination of sizes and colors exists for a given item
    public static function combinationExists(
        int $itemId,
        array $sizeIds,
        array $colorIds,
        ?int $ignoreVariantId = null
    ): bool {
        $query = self::where('item_id', $itemId);

        if ($ignoreVariantId) {
            $query->where('id', '!=', $ignoreVariantId);
        }

        return $query->whereHas('sizes', function ($q) use ($sizeIds) {
            $q->whereIn('sizes.id', $sizeIds);
        }, '=', count($sizeIds))
            ->whereHas('colors', function ($q) use ($colorIds) {
                $q->whereIn('colors.id', $colorIds);
            }, '=', count($colorIds))
            ->exists();
    }

    // Generate SKU based on item ID, sizes, and colors
    public static function generateSku(int $itemId, array $sizeIds, array $colorIds): string
    {
        $sizeCodes = \App\Models\Size::whereIn('id', $sizeIds)
            ->pluck('name')
            ->map(fn($s) => strtoupper(substr($s, 0, 2)))
            ->implode('');

        $colorCodes = \App\Models\Color::whereIn('id', $colorIds)
            ->pluck('name')
            ->map(fn($c) => strtoupper(substr($c, 0, 3)))
            ->implode('');

        return sprintf(
            '%d-%s-%s-%s',
            $itemId,
            $sizeCodes,
            $colorCodes,
            strtoupper(Str::random(4))
        );
    }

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

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;


class ItemVariant extends Model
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
            ->orderBy('name')
            ->pluck('name')
            ->map(fn($s) => strtoupper(substr(preg_replace('/\s+/', '', $s), 0, 2)))
            ->implode('');

        $colorCodes = \App\Models\Color::whereIn('id', $colorIds)
            ->orderBy('name')
            ->pluck('name')
            ->map(fn($c) => strtoupper(substr(preg_replace('/\s+/', '', $c), 0, 1)))
            ->implode('');

        return strtoupper(implode('-', array_filter([
            $itemId,
            $sizeCodes,
            $colorCodes,
            Str::random(4),
        ])));
    }

    public function getDisplayNameAttribute(): string
    {
        $itemName = $this->item?->item_name ?? '-';

        $sizes = $this->sizes->pluck('name')->implode('/');
        $colors = $this->colors->pluck('name')->implode('/');

        return trim("{$itemName} ({$sizes} - {$colors})");
    }

    // Variant → Item
    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function sizes()
    {
        return $this->belongsToMany(
            Size::class,
            'item_variant_sizes',   // ← your actual table name
            'item_variant_id',
            'size_id'
        );
    }

    public function colors()
    {
        return $this->belongsToMany(
            Color::class,
            'item_variant_colors',  // ← your actual table name
            'item_variant_id',
            'color_id'
        );
    }


    // Variant → Order Items
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function combinations()
    {
        return $this->hasMany(ItemVariantCombination::class);
    }
}

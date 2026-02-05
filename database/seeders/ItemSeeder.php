<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $itemNames = [
            'T-Shirt',
            'Jeans',
            'Hoodie',
            'Jacket',
            'Shorts',
            'Sweater',
            'Dress',
            'Pants',
            'Skirt',
            'Coat'
        ];

        // Shuffle and take first 10
        shuffle($itemNames);

        foreach (array_slice($itemNames, 0, 10) as $name) {
            Item::create([
                'item_name' => $name,
                'active' => true,
            ]);
        }
    }
}

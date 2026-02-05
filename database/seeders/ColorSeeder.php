<?php

namespace Database\Seeders;

use App\Models\Color;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ColorSeeder extends Seeder
{
    public function run(): void
    {
        $colors = [
            'Red',
            'Blue',
            'Green',
            'Yellow',
            'Purple',
            'Orange',
            'Pink',
            'Black',
            'White',
            'Gray'
        ];

        // Shuffle and take first 10
        shuffle($colors);

        foreach (array_slice($colors, 0, 10) as $color) {
            Color::create([
                'name' => $color,
                
            ]);
        }
    }
}

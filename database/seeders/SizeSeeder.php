<?php

namespace Database\Seeders;

use App\Models\Size;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SizeSeeder extends Seeder
{
    public function run(): void
    {
        $sizes = [
            'XS',
            'S',
            'M',
            'L',
            'XL',
            'XXL',
            'XXXL',
            '28',
            '30',
            '32'
        ];

        // Shuffle and take first 10
        shuffle($sizes);

        foreach (array_slice($sizes, 0, 10) as $size) {
            Size::create([
                'name' => $size,
            ]);
        }
    }
}

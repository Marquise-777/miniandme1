<?php

namespace Database\Seeders;

use App\Models\Category;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $randomWords = [
            'Elephant',
            'Sunshine',
            'Keyboard',
            'Mountain',
            'Ocean',
            'Butterfly',
            'Galaxy',
            'Thunder',
            'Phoenix',
            'Horizon',
            'Crystal',
            'Aurora',
            'Velocity',
            'Nebula',
            'Quantum',
            'Serenity',
            'Vortex',
            'Infinity',
            'Eclipse',
            'Paradox'
        ];

        // Shuffle and take first 10
        shuffle($randomWords);

        foreach (array_slice($randomWords, 0, 10) as $word) {
            Category::create([
                'name' => $word,
                'active' => true,
            ]);
        }
    }
}

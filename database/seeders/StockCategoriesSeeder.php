<?php

namespace Database\Seeders;

use App\Models\StockCategory;
use Illuminate\Database\Seeder;

class StockCategoriesSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Boissons',
                'color' => 'blue',
            ],
            [
                'name' => 'Nourriture',
                'color' => 'green',
            ],
            [
                'name' => 'Matériel électronique',
                'color' => 'purple',
            ],
            [
                'name' => 'Mobilier extérieur',
                'color' => 'yellow',
            ],
            [
                'name' => 'Consommables',
                'color' => 'red',
            ],
        ];

        foreach ($categories as $category) {
            StockCategory::create($category);
        }
    }
}

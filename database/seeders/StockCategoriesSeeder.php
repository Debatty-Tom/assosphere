<?php

namespace Database\Seeders;

use App\Models\Organization;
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
                'expiration_date' => true,
            ],
            [
                'name' => 'Nourriture',
                'color' => 'green',
                'expiration_date' => true,
            ],
            [
                'name' => 'Matériel électronique',
                'color' => 'purple',
                'expiration_date' => false,
            ],
            [
                'name' => 'Mobilier extérieur',
                'color' => 'yellow',
                'expiration_date' => false,
            ],
            [
                'name' => 'Consommables',
                'color' => 'red',
                'expiration_date' => true,
            ],
        ];

        $organizations = Organization::all();

        foreach ($categories as $category) {
            StockCategory::create([
                'name' => $category['name'],
                'color' => $category['color'],
                'expiration_date' => $category['expiration_date'],
                'organization_id' => $organizations->random()->id,
            ]);
        }
    }
}

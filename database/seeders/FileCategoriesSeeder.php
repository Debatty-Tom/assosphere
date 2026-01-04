<?php

namespace Database\Seeders;

use App\ColorsEnum;
use App\Models\FileCategory;
use App\Models\Organization;
use App\Models\StockLot;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FileCategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Legal',
            'Invoices',
            'Status',
        ];
        $organizations = Organization::all();

        foreach ($organizations as $organization) {
            foreach ($categories as $category) {
                FileCategory::create([
                    'name' => $category,
                    'color' => fake()->randomElement(ColorsEnum::cases()),
                    'organization_id' => $organization->id,
                ]);
            }
        }
    }
}

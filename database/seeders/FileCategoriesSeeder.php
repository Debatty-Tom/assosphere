<?php

namespace Database\Seeders;

use App\Models\FileCategory;
use App\Models\Organization;
use App\Support\ColorsEnum;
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
        $colors = ColorsEnum::cases();


        foreach ($organizations as $organization) {
            foreach ($categories as $category) {
                $randomColor = $colors[array_rand($colors)];
                FileCategory::create([
                    'name' => $category,
                    'color' => $randomColor->value,
                    'organization_id' => $organization->id,
                ]);
            }
        }
    }
}

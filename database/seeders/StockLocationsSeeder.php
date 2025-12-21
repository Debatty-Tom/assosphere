<?php

namespace Database\Seeders;

use App\Models\StockLocation;
use Illuminate\Database\Seeder;

class StockLocationsSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [
            ['name' => 'Entrepôt communal'],
            ['name' => 'Salle des fêtes'],
            ['name' => 'Local technique'],
            ['name' => 'Container extérieur'],
            ['name' => 'Garage municipal'],
        ];

        foreach ($locations as $location) {
            StockLocation::create($location);
        }
    }
}

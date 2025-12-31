<?php

namespace Database\Seeders;

use App\Models\Organization;
use App\Models\StockLocation;
use Illuminate\Database\Seeder;

class StockLocationsSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [
            'Entrepôt communal',
            'Salle des fêtes',
            'Local technique',
            'Container extérieur',
            'Garage municipal',
        ];

        $organizations = Organization::all();

        foreach ($organizations as $organization) {
            StockLocation::create([
                'name' => $locations[random_int(0, 4)],
                'address' => fake()->address,
                'organization_id' => $organization->id,
            ]);
        }
    }
}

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

        $addresses = [
            '12 rue de la Liberté, 75001 Paris',
            '5 avenue Victor Hugo, 69002 Lyon',
            '23 boulevard Saint-Germain, 75005 Paris',
            '10 rue des Fleurs, 13001 Marseille',
            '7 place de la République, 31000 Toulouse',
        ];

        $organizations = Organization::all();

        foreach ($organizations as $organization) {
            for ($i = 0; $i < 2; $i++) {
                $locationKey = array_rand($locations);
                $addressKey = array_rand($addresses);
                StockLocation::create([
                    'name' => $locations[$locationKey],
                    'address' => $addresses[$addressKey],
                    'organization_id' => $organization->id,
                ]);
            }
        }
    }
}

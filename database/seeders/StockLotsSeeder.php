<?php

namespace Database\Seeders;

use App\Models\StockItem;
use App\Models\StockLocation;
use App\Models\StockLot;
use Illuminate\Database\Seeder;

class StockLotsSeeder extends Seeder
{
    public function run(): void
    {
        $items = StockItem::all()->keyBy('name');
        $locations = StockLocation::all()->keyBy('name');

        $lots = [
            [
                'item' => 'Bouteille de Coca 25cl',
                'location' => 'Entrepôt communal',
                'quantity' => 120,
                'expiration_date' => '2025-06-30',
            ],
            [
                'item' => 'Vin chaud 1L',
                'location' => 'Entrepôt communal',
                'quantity' => 80,
                'expiration_date' => '2025-01-15',
            ],
            [
                'item' => 'Chips sel Lay’s 200g',
                'location' => 'Salle des fêtes',
                'quantity' => 60,
                'expiration_date' => '2024-11-10',
            ],
            [
                'item' => 'Gaufres',
                'location' => 'Salle des fêtes',
                'quantity' => 40,
                'expiration_date' => '2024-12-05',
            ],
            [
                'item' => 'Bière blonde 33cl',
                'location' => 'Entrepôt communal',
                'quantity' => 200,
                'expiration_date' => '2025-08-20',
            ],
            [
                'item' => 'Enceinte amplifiée',
                'location' => 'Local technique',
                'quantity' => 4,
                'expiration_date' => null,
            ],
            [
                'item' => 'Micro sans fil',
                'location' => 'Local technique',
                'quantity' => 6,
                'expiration_date' => null,
            ],
            [
                'item' => 'Table pliante',
                'location' => 'Garage municipal',
                'quantity' => 30,
                'expiration_date' => null,
            ],
            [
                'item' => 'Chaise pliante',
                'location' => 'Garage municipal',
                'quantity' => 120,
                'expiration_date' => null,
            ],
            [
                'item' => 'Gobelets réutilisables',
                'location' => 'Container extérieur',
                'quantity' => 500,
                'expiration_date' => null,
            ],
        ];

        foreach ($lots as $lot) {
            $item = $items[$lot['item']] ?? null;
            $location = $locations[$lot['location']] ?? null;

            if (! $item || ! $location) {
                continue;
            }

            StockLot::create([
                'stock_item_id' => $item->id,
                'stock_location_id' => $location->id,
                'quantity' => $lot['quantity'],
                'expiration_date' => $lot['expiration_date'],
            ]);
        }
    }
}

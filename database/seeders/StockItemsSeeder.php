<?php

namespace Database\Seeders;

use App\Models\Organization;
use App\Models\StockCategory;
use App\Models\StockItem;
use Illuminate\Database\Seeder;

class StockItemsSeeder extends Seeder
{
    public function run(): void
    {
        $categories = StockCategory::all()->keyBy('name');

        $stockItems = [
            'Boissons' => [
                'Bouteille de Coca 25cl',
                'Bouteille d’eau plate 50cl',
                'Bouteille d’eau pétillante 50cl',
                'Vin chaud 1L',
                'Jus d’orange 1L',
                'Bière blonde 33cl',
            ],

            'Nourriture' => [
                'Chips sel Lay’s 200g',
                'Chips paprika 200g',
                'Saucisses pour barbecue',
                'Pain burger',
                'Gaufres',
                'Crêpes',
            ],

            'Matériel électronique' => [
                'Enceinte amplifiée',
                'Table de mixage',
                'Micro sans fil',
                'Projecteur LED',
                'Rallonge électrique 20m',
            ],

            'Mobilier extérieur' => [
                'Table pliante',
                'Chaise pliante',
                'Barrière de sécurité',
                'Tente 3x3m',
                'Banc extérieur',
            ],

            'Consommables' => [
                'Gobelets réutilisables',
                'Serviettes en papier',
                'Sacs poubelle 100L',
                'Nappes jetables',
            ],
        ];

        $organizations = Organization::all();

        foreach ($organizations as $organization) {

            foreach ($stockItems as $categoryName => $items) {
                $category = $categories[$categoryName] ?? null;

                if (!$category) {
                    continue;
                }

                foreach ($items as $itemName) {
                    StockItem::create([
                        'name' => $itemName,
                        'stock_category_id' => $category->id,
                        'organization_id' => $organization->id,
                    ]);
                }
            }
        }

    }
}

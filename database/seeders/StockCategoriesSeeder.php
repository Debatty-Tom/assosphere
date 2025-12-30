<?php

namespace Database\Seeders;

use App\AlertType;
use App\Models\Organization;
use App\Models\StockAlert;
use App\Models\StockCategory;
use App\Models\StockItem;
use App\Models\StockLot;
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

        $newCategories = [];

        foreach ($organizations as $organization) {
            foreach ($categories as $category) {
                $newCategorie = StockCategory::create([
                    'name' => $category['name'],
                    'color' => $category['color'],
                    'expiration_date' => $category['expiration_date'],
                    'organization_id' => $organization->id,
                ]);

                $newCategories[$newCategorie->name] = $newCategorie;
            }

            foreach ($stockItems as $categoryName => $items) {

                $category = $newCategories[$categoryName] ?? null;

                if (!$category) {
                    continue;
                }

                foreach ($items as $itemName) {
                    $stockItem = StockItem::create([
                        'name' => $itemName,
                        'stock_category_id' => $category->id,
                        'organization_id' => $organization->id,
                    ]);

                    if ($stockItem->id === 3) {
                        StockAlert::create([
                            'type' => AlertType::Item,
                            'stock_item_id' => $stockItem->id,
                            'organization_id' => $organization->id,
                        ]);
                    }
                }
            }

            $newCategories = [];
        }
    }
}

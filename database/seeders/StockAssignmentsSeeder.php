<?php

namespace Database\Seeders;

use App\Models\Organization;
use App\Models\StockAlert;
use App\Models\StockAssignment;
use App\Support\AlertType;
use Illuminate\Database\Seeder;

class StockAssignmentsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $organizations = Organization::all();

        foreach ($organizations as $organization) {

            $availableLots = $organization->stockLots()->get()->shuffle();

            for ($i = 0; $i < 5; $i++) {
                $project = $organization->projects()->inRandomOrder()->first();
                if (!$project) continue;

                $edition = $project->projectEditions()->inRandomOrder()->first();
                if (!$edition) continue;

                $lot = $availableLots->shift();
                if (!$lot) break;

                $stockAssignment = StockAssignment::create([
                    'project_edition_id' => $edition->id,
                    'stock_lot_id' => $lot->id,
                    'organization_id' => $organization->id,
                ]);

                if ($stockAssignment->id === 7) {
                    StockAlert::create([
                        'type' => AlertType::Expiration,
                        'stock_lot_id' => $lot->id,
                        'organization_id' => $organization->id,
                    ]);
                }
            }
        }
    }
}

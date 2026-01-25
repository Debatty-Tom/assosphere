<?php

namespace Database\Seeders;

use App\Models\Organization;
use App\Models\StockAlert;
use App\Models\StockAssignment;
use App\Support\AlertType;
use App\Support\LotAvailability;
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

            foreach ($organization->projects as $project) {
                foreach ($project->projectEditions as $edition) {

                    for ($i = 0; $i < 2; $i++) {
                        $lot = $availableLots->shift();
                        if (!$lot) break;

                        StockAssignment::create([
                            'project_edition_id' => $edition->id,
                            'stock_lot_id' => $lot->id,
                            'organization_id' => $organization->id,
                        ]);

                        $lot->availability = LotAvailability::Booked->value;
                        $lot->save();
                    }
                }
            }
        }
    }
}

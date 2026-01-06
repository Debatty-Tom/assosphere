<?php

namespace Database\Seeders;

use App\Models\Organization;
use App\Models\StockItem;
use App\Models\StockLocation;
use App\Models\StockLot;
use App\Support\LotAvailability;
use App\Support\LotStatus;
use Illuminate\Database\Seeder;

class StockLotsSeeder extends Seeder
{
    public function run(): void
    {
        $organizations = Organization::all();

        $expirationDates = [
            now()->addMonths(3),
            now()->addMonths(6),
            now()->addMonths(12),
            now()->addMonths(18),
            now()->addMonths(24),
        ];

        foreach ($organizations as $organization) {
            for ($i = 0; $i < 5; $i++) {
                $organizationId = $organization->id;
                $quantity = random_int(1, 100);

                $stockItem = $organization->stockItems()
                    ->inRandomOrder()
                    ->first();

                $stockLocation = $organization->stockLocations()
                    ->inRandomOrder()
                    ->first();

                $expirationDate = $stockItem->stockCategory?->expiration_date
                    ? $expirationDates[$i % count($expirationDates)]
                    : null;

                StockLot::create([
                    'stock_item_id' => $stockItem->id,
                    'stock_location_id' => $stockLocation->id,
                    'quantity' => $quantity,
                    'expiration_date' => $expirationDate,
                    'status' => LotStatus::InStock->value,
                    'availability' => LotAvailability::Available->value,
                    'organization_id' => $organizationId,
                ]);
            }
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Organization;
use App\Models\StockItem;
use App\Models\StockLocation;
use App\Models\StockLot;
use App\Support\LotAvailability;
use App\Support\LotStatus;
use Brick\Money\Money;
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
            foreach ($organization->stockItems as $stockItem) {
                if (random_int(1, 100) <= 30) {
                    continue;
                }

                $quantity = random_int(1, 100);

                $stockLocation = $organization->stockLocations()
                    ->inRandomOrder()
                    ->first();

                $expirationDate = $stockItem->stockCategory?->expiration_date
                    ? collect($expirationDates)->random()
                    : null;

                $price = Money::of(random_int(100, 10000) / 100, 'EUR');

                StockLot::create([
                    'stock_item_id' => $stockItem->id,
                    'stock_location_id' => $stockLocation->id,
                    'quantity' => $quantity,
                    'price_amount' => $price->getMinorAmount()->toInt(),
                    'price_currency' => $price->getCurrency()->getCurrencyCode(),
                    'expiration_date' => $expirationDate,
                    'status' => LotStatus::InStock->value,
                    'availability' => LotAvailability::Available->value,
                    'organization_id' => $organization->id,
                ]);
            }
        }
    }
}

<?php

namespace Database\Factories;

use App\Models\StockItem;
use App\Models\StockLocation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\StockLot>
 */
class StockLotFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'stock_item_id' => StockItem::inRandomOrder()->first()->id,
            'stock_location_id' => StockLocation::inRandomOrder()->first()->id,
            'quantity' => fake()->numberBetween(1, 100),
            'expiration_date' => fake()->dateTimeBetween(startDate: '-2 years', endDate: '+2 years')->format('Y-m-d'),
        ];
    }
}

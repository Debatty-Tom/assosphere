<?php

namespace Database\Factories;

use App\Models\ProjectEdition;
use App\Models\StockLot;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\StockAssignment>
 */
class StockAssignmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'project_edition_id' => ProjectEdition::inRandomOrder()->first()->id,
            'stock_lot_id' => StockLot::inRandomOrder()->first()->id,
        ];
    }
}

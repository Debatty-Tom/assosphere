<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\StockCategory>
 */
class StockCategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        return [
            'name' => fake()->words(2, true),
            'color' => $this->getColor(),
        ];
    }

    protected function getColor()
    {
        $colors = ['red', 'green', 'purple', 'yellow'];

        $key = array_rand($colors);

        return $colors[$key];
    }
}

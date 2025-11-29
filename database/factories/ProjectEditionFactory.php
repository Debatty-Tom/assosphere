<?php

namespace Database\Factories;

use App\Models\Note;
use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProjectEdition>
 */
class ProjectEditionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'description' => fake()->sentence(),
            'date' => fake()->dateTime(),
            'project_id' => Project::all()->random()->id,
            'note_id' => Note::all()->random()->id,
        ];
    }
}

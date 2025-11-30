<?php

namespace Database\Seeders;

use App\Models\Note;
use App\Models\ProjectEdition;
use Illuminate\Database\Seeder;

class ProjectEditionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ProjectEdition::factory(20)
            ->has(
                Note::factory()
                    ->count(3),
            )
            ->create();
    }
}

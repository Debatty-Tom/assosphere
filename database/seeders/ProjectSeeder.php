<?php

namespace Database\Seeders;

use App\Models\Note;
use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Project::factory(20)
            ->has(
                Note::factory()
                    ->count(3),
            )
            ->create();
    }
}

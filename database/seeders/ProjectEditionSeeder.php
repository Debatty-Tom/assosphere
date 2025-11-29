<?php

namespace Database\Seeders;

use App\Models\ProjectEdition;
use Illuminate\Database\Seeder;

class ProjectEditionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ProjectEdition::factory()->count(20)->create();
    }
}

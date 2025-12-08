<?php

namespace Database\Seeders;

use App\Models\StockAssignment;
use Illuminate\Database\Seeder;

class StockAssignmentsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        StockAssignment::factory()->count(10)->create();
    }
}

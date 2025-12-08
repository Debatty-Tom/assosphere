<?php

namespace Database\Seeders;

use App\Models\StockLot;
use Illuminate\Database\Seeder;

class StockLotsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        StockLot::factory()->count(10)->create();
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(OrganizationSeeder::class);
        $this->call(UsersSeeder::class);
        $this->call(RolesSeeder::class);
        $this->call(OrganizationUserSeeder::class);
        $this->call(ProjectSeeder::class);
//        $this->call(NotesSeeder::class);
        $this->call(ProjectEditionSeeder::class);
        $this->call(StockLocationsSeeder::class);
        $this->call(StockCategoriesSeeder::class);
        $this->call(StockItemsSeeder::class);
        $this->call(StockLotsSeeder::class);
        $this->call(StockAssignmentsSeeder::class);

        $this->call(ArticlesSeeder::class);
        $this->call(SpeakersSeeder::class);
        $this->call(TalksSeeder::class);
    }
}

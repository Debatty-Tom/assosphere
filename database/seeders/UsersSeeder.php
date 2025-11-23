<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        User::factory()
            ->create([
                'name' => 'Test user',
                'email' => 'test@example.com',
                'password' => bcrypt('test'),
                'role_id' => Role::firstWhere('reference', 'admin')->id,
            ]);
        User::factory(10)
            ->create();
    }
}

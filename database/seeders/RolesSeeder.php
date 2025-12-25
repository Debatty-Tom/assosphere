<?php

namespace Database\Seeders;

use App\Models\Organization;
use App\Models\Project;
use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'reference' => 'admin',
                'name' => 'Administrator'
            ],
            [
                'reference' => 'helpdesk',
                'name' => 'Helpdesk'
            ],
            [
                'reference' => 'sales',
                'name' => 'Sales'
            ],
        ];
        $organizations = Organization::all();
        foreach ($organizations as $organization) {
            foreach ($roles as $role) {
                Role::create([
                    'reference' => $role['reference'],
                    'name' => $role['name'],
                    'organization_id' => $organization->id,
                ]);
            }
        }
    }
}

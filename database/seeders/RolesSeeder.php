<?php

namespace Database\Seeders;

use App\Models\Organization;
use App\Models\OrganizationUser;
use App\Models\Project;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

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
            $newRoles = [];
            foreach ($roles as $role) {
                $newRoles[] = Role::create([
                    'reference' => $role['reference'],
                    'name' => $role['name'],
                    'organization_id' => $organization->id,
                ]);
            }

            for ($i = 0; $i < 2; $i++) {
                $user = User::factory()->create();
                $userRole = array_rand($newRoles);

                OrganizationUser::create([
                    'user_id' => $user->id,
                    'organization_id' => $organization->id,
                    'role_id' => $newRoles[$userRole]->id,
                ]);
            }
        }
    }
}

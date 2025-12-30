<?php

namespace Database\Seeders;

use App\Models\Organization;
use App\Models\OrganizationUser;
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
                $user = User::factory()->create([
                    'current_organization_id' => $organization->id,
                    'default_organization_id' => $organization->id,
                ]);
                $userRole = array_rand($newRoles);

                OrganizationUser::create([
                    'user_id' => $user->id,
                    'organization_id' => $organization->id,
                    'role_id' => $newRoles[$userRole]->id,
                ]);
            }
        }

        $adminOrganization = Organization::all()->random();
        $adminRole = $adminOrganization->roles()->get()->random();
        $admin = User::factory()
            ->create([
                'name' => 'Test user',
                'email' => 'test@example.com',
                'password' => bcrypt('test'),
                'current_organization_id' => $adminOrganization->id,
                'default_organization_id' => $adminOrganization->id,
            ]);

        OrganizationUser::create([
            'user_id' => $admin->id,
            'organization_id' => $adminOrganization->id,
            'role_id' => $adminRole->id,
        ]);
    }
}

<?php

namespace Database\Seeders;

use App\Models\Organization;
use App\Models\OrganizationUser;
use App\Models\Role;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rolesData = [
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

        $usersData = [
            ['name' => 'Admin User', 'email' => 'admin@example.com'],
            ['name' => 'Alice Martin', 'email' => 'alice@example.com'],
            ['name' => 'Bob Dupont', 'email' => 'bob@example.com'],
            ['name' => 'Claire Bernard', 'email' => 'claire@example.com'],
            ['name' => 'David Leroy', 'email' => 'david@example.com'],
            ['name' => 'Emma Robert', 'email' => 'emma@example.com'],
            ['name' => 'Franck Petit', 'email' => 'franck@example.com'],
            ['name' => 'Julie Moreau', 'email' => 'julie@example.com'],
            ['name' => 'Lucas Girard', 'email' => 'lucas@example.com'],
            ['name' => 'Nina Fontaine', 'email' => 'nina@example.com'],
        ];

        $tfeUsers = [
            ['name' => 'Dominique Vilain', 'email' => 'dominique.vilain@hepl.be'],
            ['name' => 'Maud Wera', 'email' => 'maud.wera@hepl.be'],
            ['name' => 'Myriam Dupont', 'email' => 'myriam.dupont@hepl.be'],
            ['name' => 'Francois Parmentier', 'email' => 'francois.parmentier@hepl.be'],
            ['name' => 'Daniel Schreurs', 'email' => 'daniel.schreurs@hepl.be'],
            ['name' => 'Dylan Jacquet', 'email' => 'dylan.jacquet@hepl.be'],
            ['name' => 'Toon Van den Bos', 'email' => 'toon@whitecube.be'],
        ];

        $password = Hash::make('password');
        $organizations = Organization::all();
        $adminOrganization = Organization::all()->random();
        $users = collect();

        $admin = User::create([
            'name' => 'Test user',
            'email' => 'test@example.com',
            'password' => bcrypt('test'),
            'email_verified_at' => now(),
            'current_organization_id' => $adminOrganization->id,
            'default_organization_id' => $adminOrganization->id,
            'remember_token' => Str::random(10),
        ]);

        $tfeUsersCollection = collect();

        foreach ($tfeUsers as $tfeUserData) {
            $tfeUsersCollection->push(
                User::create([
                    'name' => $tfeUserData['name'],
                    'email' => $tfeUserData['email'],
                    'email_verified_at' => now(),
                    'password' => $password,
                    'current_organization_id' => 1,
                    'default_organization_id' => 1,
                    'remember_token' => Str::random(10),
                ])
            );
        }

        foreach ($usersData as $index => $userData) {
            $organization = $organizations[$index];

            $users->push(
                User::create([
                    'name' => $userData['name'],
                    'email' => $userData['email'],
                    'email_verified_at' => now(),
                    'password' => $password,
                    'current_organization_id' => $organization->id,
                    'default_organization_id' => $organization->id,
                    'remember_token' => Str::random(10),
                ])
            );
        }

        foreach ($organizations as $organizationIndex => $organization) {
            $roles = collect();
            foreach ($rolesData as $roleData) {
                $roles->push(
                    Role::create([
                        'reference' => $roleData['reference'],
                        'name' => $roleData['name'],
                        'organization_id' => $organization->id,
                    ])
                );
            }

            OrganizationUser::create([
                'user_id' => $admin->id,
                'organization_id' => $organization->id,
                'role_id' => $roles->random()->id,
            ]);

            $otherUsers = $users->slice($organizationIndex, 2);

            foreach ($otherUsers as $user) {
                OrganizationUser::create([
                    'user_id' => $user->id,
                    'organization_id' => $organization->id,
                    'role_id' => $roles->random()->id,
                ]);
            }
            if (isset($tfeUsersCollection[$organizationIndex])) {
                $tfeUser = $tfeUsersCollection[$organizationIndex];

                $tfeUser->current_organization_id = $organization->id;
                $tfeUser->default_organization_id = $organization->id;
                $tfeUser->save();

                OrganizationUser::create([
                    'user_id' => $tfeUsersCollection[$organizationIndex]->id,
                    'organization_id' => $organization->id,
                    'role_id' => $roles->first()->id,
                ]);
            }

        }
    }
}

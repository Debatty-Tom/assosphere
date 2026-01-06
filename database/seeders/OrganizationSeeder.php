<?php

namespace Database\Seeders;

use App\Models\Organization;
use Illuminate\Database\Seeder;

class OrganizationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $organizations = [
            [
                'name' => 'Hiker',
                'description' => 'Plateforme de gestion de contenu et d’applications.',
                'pages' => ['home', 'about', 'contact'],
            ],
            [
                'name' => 'Alpine Group',
                'description' => 'Organisation spécialisée dans les activités de montagne.',
                'pages' => ['home', 'events'],
            ],
            [
                'name' => 'Trail Connect',
                'description' => 'Communauté de passionnés de trail et randonnée.',
                'pages' => ['home', 'blog'],
            ],
            [
                'name' => 'Summit Labs',
                'description' => 'Laboratoire d’innovation outdoor.',
                'pages' => ['home', 'projects'],
            ],
            [
                'name' => 'Peak Solutions',
                'description' => 'Solutions numériques pour le sport et l’aventure.',
                'pages' => ['home', 'services'],
            ],
            [
                'name' => 'North Ridge',
                'description' => 'Association de guides de haute montagne.',
                'pages' => ['home', 'guides'],
            ],
            [
                'name' => 'Wild Path',
                'description' => 'Exploration et préservation des sentiers sauvages.',
                'pages' => ['home', 'missions'],
            ],
            [
                'name' => 'Basecamp Studio',
                'description' => 'Studio créatif orienté outdoor et voyage.',
                'pages' => ['home', 'portfolio'],
            ],
            [
                'name' => 'Cliffside Network',
                'description' => 'Réseau de professionnels de l’escalade.',
                'pages' => ['home', 'members'],
            ],
            [
                'name' => 'Terra Nova',
                'description' => 'Organisation dédiée à l’exploration durable.',
                'pages' => ['home', 'research'],
            ],
        ];

        foreach ($organizations as $organization) {
            Organization::Create([
                'name' => $organization['name'],
                'description' => $organization['description'],
                'pages' => $organization['pages'],
            ]);
        }
    }
}

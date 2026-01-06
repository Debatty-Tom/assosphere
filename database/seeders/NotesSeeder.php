<?php

namespace Database\Seeders;

use App\Models\Note;
use App\Models\Organization;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NotesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $notes = [
            [
                'title' => 'Bienvenue sur Hiker',
                'note' => 'Cette note sert d’introduction à la plateforme Hiker.',
            ],
            [
                'title' => 'Organisation du projet',
                'note' => 'Pensez à structurer les projets par édition.',
            ],
            [
                'title' => 'Gestion du stock',
                'note' => 'Les lots expirés doivent être vérifiés régulièrement.',
            ],
            [
                'title' => 'Règles de sécurité',
                'note' => 'Respecter les procédures de sécurité sur le terrain.',
            ],
            [
                'title' => 'Suivi des tâches',
                'note' => 'Chaque tâche doit être assignée à au moins un utilisateur.',
            ],
            [
                'title' => 'Notes de réunion',
                'note' => 'Résumé de la réunion hebdomadaire de l’équipe.',
            ],
            [
                'title' => 'Améliorations futures',
                'note' => 'Ajouter un système de notifications.',
            ],
            [
                'title' => 'Gestion des utilisateurs',
                'note' => 'Les rôles doivent être revus à chaque nouvelle édition.',
            ],
            [
                'title' => 'Roadmap produit',
                'note' => 'Prévoir une version beta publique.',
            ],
            [
                'title' => 'Feedback utilisateurs',
                'note' => 'Centraliser les retours dans cette section.',
            ],
        ];

        $organizations = Organization::all();

        foreach ($organizations as $organization) {
            for ($i = 0; $i < 4; $i++) {
                $note = array_rand($notes);
                $authorId = $organization->users->random()->first()->id;

                Note::create([
                    'title' => $notes[$note]['title'],
                    'note' => $notes[$note]['note'],
                    'author_id' => $authorId,
                ]);
            }
        }
    }
}

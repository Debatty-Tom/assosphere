<?php

namespace Database\Seeders;

use App\Models\Note;
use App\Models\Organization;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'name' => 'Marché de Noël',
                'description' => 'Organisation du marché de Noël annuel avec stands, animations et illuminations.',
                'notes' => [
                    [
                        'title' => 'Stands et exposants',
                        'note' => 'Confirmer la liste des exposants et attribuer les emplacements.',
                    ],
                    [
                        'title' => 'Animations',
                        'note' => 'Prévoir une chorale, un stand photo avec le Père Noël et des ateliers enfants.',
                    ],
                    [
                        'title' => 'Sécurité',
                        'note' => 'Contacter la police locale et prévoir un agent de sécurité.',
                    ],
                ],
            ],
            [
                'name' => 'Fête de quartier',
                'description' => 'Événement convivial pour rassembler les habitants autour d’activités et de repas partagés.',
                'notes' => [
                    [
                        'title' => 'Autorisation communale',
                        'note' => 'Déposer la demande d’autorisation auprès de la mairie.',
                    ],
                    [
                        'title' => 'Restauration',
                        'note' => 'Organisation d’un barbecue et gestion des boissons.',
                    ],
                    [
                        'title' => 'Communication',
                        'note' => 'Distribution de flyers et annonce sur les réseaux sociaux.',
                    ],
                ],
            ],
            [
                'name' => 'Festival de musique en plein air',
                'description' => 'Festival local mettant en avant des groupes et artistes de la région.',
                'notes' => [
                    [
                        'title' => 'Programmation',
                        'note' => 'Sélectionner les groupes et établir le planning des concerts.',
                    ],
                    [
                        'title' => 'Son et éclairage',
                        'note' => 'Réserver le matériel de sonorisation et d’éclairage.',
                    ],
                    [
                        'title' => 'Gestion du public',
                        'note' => 'Prévoir des bénévoles pour l’accueil et la billetterie.',
                    ],
                ],
            ],
            [
                'name' => 'Brocante annuelle',
                'description' => 'Organisation de la brocante du quartier avec particuliers et professionnels.',
                'notes' => [
                    [
                        'title' => 'Inscriptions',
                        'note' => 'Ouvrir les inscriptions pour les exposants.',
                    ],
                    [
                        'title' => 'Plan des emplacements',
                        'note' => 'Définir le plan des stands et numérotation.',
                    ],
                    [
                        'title' => 'Circulation',
                        'note' => 'Mettre en place des déviations et barrières.',
                    ],
                ],
            ],
            [
                'name' => 'Soirée caritative',
                'description' => 'Soirée de récolte de fonds au profit d’une association locale.',
                'notes' => [
                    [
                        'title' => 'Partenaires',
                        'note' => 'Contacter les sponsors et partenaires locaux.',
                    ],
                    [
                        'title' => 'Programme',
                        'note' => 'Prévoir discours, animations et vente aux enchères.',
                    ],
                    [
                        'title' => 'Suivi financier',
                        'note' => 'Centraliser les dons et établir un bilan financier.',
                    ],
                ],
            ],
        ];


        $users = User::all();
        $organizations = Organization::all();

        foreach ($projects as $projectData) {
            $project = Project::create([
                'name' => $projectData['name'],
                'description' => $projectData['description'],
                'organization_id' => $organization = $organizations->random()->id,
            ]);

            foreach ($projectData['notes'] as $noteData) {
                Note::create([
                    'title' => $noteData['title'],
                    'note' => $noteData['note'],
                    'author_id' => $users->random()->id,
                    'project_id' => $project->id,
                    'organization_id' => $organization,
                ]);
            }
        }
    }
}

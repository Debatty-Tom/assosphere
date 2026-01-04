<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\Note;
use App\Models\Organization;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Support\TaskSatus;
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
                'tasks' => [
                    [
                        'title' => 'Réserver les chalets',
                        'description' => 'Contacter le fournisseur pour la location des chalets.',
                    ],
                    [
                        'title' => 'Valider les exposants',
                        'description' => 'Finaliser la liste des exposants participants.',
                    ],
                    [
                        'title' => 'Installer les décorations',
                        'description' => 'Mettre en place les illuminations et décorations de Noël.',
                    ],
                    [
                        'title' => 'Planifier les animations',
                        'description' => 'Définir les horaires des animations et spectacles.',
                    ],
                    [
                        'title' => 'Organiser la sécurité',
                        'description' => 'Coordonner les agents de sécurité et la police municipale.',
                    ],
                ]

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
                'tasks' => [
                    [
                        'title' => 'Déposer la demande en mairie',
                        'description' => 'Remplir et envoyer les documents d’autorisation.',
                    ],
                    [
                        'title' => 'Commander le matériel',
                        'description' => 'Réserver tables, bancs et barnums.',
                    ],
                    [
                        'title' => 'Organiser la restauration',
                        'description' => 'Prévoir le barbecue et la gestion des boissons.',
                    ],
                    [
                        'title' => 'Recruter des bénévoles',
                        'description' => 'Mobiliser les habitants pour aider à l’événement.',
                    ],
                    [
                        'title' => 'Communiquer sur l’événement',
                        'description' => 'Créer et distribuer les flyers et posts réseaux sociaux.',
                    ],
                ]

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
                'tasks' => [
                    [
                        'title' => 'Sélectionner les artistes',
                        'description' => 'Contacter les groupes et confirmer leur participation.',
                    ],
                    [
                        'title' => 'Établir le planning',
                        'description' => 'Organiser l’ordre et les horaires des concerts.',
                    ],
                    [
                        'title' => 'Réserver la sonorisation',
                        'description' => 'Louer le matériel de son et d’éclairage.',
                    ],
                    [
                        'title' => 'Gérer la billetterie',
                        'description' => 'Mettre en place la vente et le contrôle des billets.',
                    ],
                    [
                        'title' => 'Prévoir la sécurité',
                        'description' => 'Coordonner sécurité et secours.',
                    ],
                ]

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
                'tasks' => [
                    [
                        'title' => 'Ouvrir les inscriptions',
                        'description' => 'Mettre en ligne le formulaire pour les exposants.',
                    ],
                    [
                        'title' => 'Attribuer les emplacements',
                        'description' => 'Organiser le plan et numéroter les stands.',
                    ],
                    [
                        'title' => 'Gérer la circulation',
                        'description' => 'Installer barrières et déviations.',
                    ],
                    [
                        'title' => 'Coordonner les bénévoles',
                        'description' => 'Affecter les bénévoles aux zones.',
                    ],
                    [
                        'title' => 'Nettoyage après l’événement',
                        'description' => 'Prévoir le nettoyage du site.',
                    ],
                ]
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
                'tasks' => [
                    [
                        'title' => 'Contacter les partenaires',
                        'description' => 'Solliciter sponsors et partenaires locaux.',
                    ],
                    [
                        'title' => 'Organiser le programme',
                        'description' => 'Préparer discours, animations et enchères.',
                    ],
                    [
                        'title' => 'Gérer la logistique',
                        'description' => 'Réserver la salle, le matériel et le traiteur.',
                    ],
                    [
                        'title' => 'Coordonner les bénévoles',
                        'description' => 'Répartir les rôles le soir de l’événement.',
                    ],
                    [
                        'title' => 'Clôturer le bilan financier',
                        'description' => 'Centraliser les dons et établir le bilan.',
                    ],
                ]
            ],
        ];


        $users = User::all();
        $organizations = Organization::all();

        foreach ($projects as $projectData) {
            $project = Project::create([
                'name' => $projectData['name'],
                'description' => $projectData['description'],
                'organization_id' => $organizationID = $organizations->random()->id,
            ]);

            foreach ($projectData['notes'] as $noteData) {
                Note::create([
                    'title' => $noteData['title'],
                    'note' => $noteData['note'],
                    'author_id' => $users->random()->id,
                    'project_id' => $project->id,
                    'organization_id' => $organizationID,
                ]);
            }

            foreach ($projectData['tasks'] as $taskData) {
                $task = Task::create([
                    'title' => $taskData['title'],
                    'description' => $taskData['description'],
                    'date' => fake()->dateTimeBetween(now(), '+1 year'),
                    'status' => TaskSatus::Pending->value,
                    'organization_id' => $organizationID,
                ]);

                $assigned_by = $users->random()->id;
                $taskUsers = $users->random(2);

                foreach ($taskUsers as $taskUser) {
                    Assignment::create([
                        'task_id' => $task->id,
                        'user_id' => $taskUser->id,
                        'assigned_by' => $assigned_by,
                        'project_id' => $project->id,
                        'project_edition_id' => null,
                    ]);
                }
            }
        }
    }
}

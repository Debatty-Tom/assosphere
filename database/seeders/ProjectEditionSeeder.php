<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\Note;
use App\Models\Project;
use App\Models\ProjectEdition;
use App\Models\StockAlert;
use App\Models\StockLot;
use App\Models\Task;
use App\Models\User;
use App\Support\AlertType;
use App\Support\LotAvailability;
use App\Support\LotStatus;
use App\Support\TaskStatus;
use Illuminate\Database\Seeder;

class ProjectEditionSeeder extends Seeder
{
    public function run(): void
    {
        $projectEditions = [
            'Marché de Noël' => [
                [
                    'description' => 'Marché de Noël 2024 avec nouveaux chalets et patinoire.',
                    'start_date' => '2024-12-14',
                    'end_date' => '2024-12-14',
                    'notes' => [
                        ['title' => 'Chalets', 'note' => 'Confirmer la location de 30 chalets et leur implantation.'],
                        ['title' => 'Patinoire', 'note' => 'Valider le prestataire, les assurances et la consommation électrique.'],
                        ['title' => 'Animations enfants', 'note' => 'Organiser les ateliers créatifs et les horaires du Père Noël.'],
                    ],
                    'tasks' => [
                        ['title' => 'Réserver chalets', 'description' => 'Contacter le fournisseur et confirmer la réservation.', 'date' => '2024-11-01'],
                        ['title' => 'Installer patinoire', 'description' => 'Préparer le site et sécuriser la patinoire.', 'date' => '2024-12-01'],
                        ['title' => 'Planifier animations', 'description' => 'Définir les horaires et affecter les bénévoles.', 'date' => '2024-11-15'],
                    ],
                ],
                [
                    'description' => 'Marché de Noël 2025 avec extension sur tout le week-end.',
                    'start_date' => '2025-12-13',
                    'end_date' => '2025-12-13',
                    'notes' => [
                        ['title' => 'Exposants', 'note' => 'Lancer l’appel à candidatures et sélectionner les artisans.'],
                        ['title' => 'Sécurité', 'note' => 'Adapter le dispositif sécurité pour deux jours.'],
                        ['title' => 'Communication', 'note' => 'Préparer affiches, réseaux sociaux et site communal.'],
                    ],
                    'tasks' => [
                        ['title' => 'Réserver prestataires', 'description' => 'Contacter traiteurs et fournisseurs.', 'date' => '2025-11-01'],
                        ['title' => 'Planifier sécurité', 'description' => 'Assigner les agents et bénévoles.', 'date' => '2025-12-01'],
                        ['title' => 'Créer supports communication', 'description' => 'Préparer affiches, flyers et posts réseaux sociaux.', 'date' => '2025-11-15'],
                    ],
                ],
            ],

            'Fête de quartier' => [
                [
                    'description' => 'Fête de quartier 2025 avec concert et repas collectif.',
                    'start_date' => '2025-06-21',
                    'end_date' => '2025-06-21',
                    'notes' => [
                        ['title' => 'Autorisation', 'note' => 'Obtenir l’autorisation de la commune et bloquer la rue.'],
                        ['title' => 'Restauration', 'note' => 'Prévoir barbecue, boissons et gestion des déchets.'],
                        ['title' => 'Concert', 'note' => 'Confirmer le groupe local et le matériel sonore.'],
                    ],
                    'tasks' => [
                        ['title' => 'Commander matériel', 'description' => 'Tables, bancs et barnums.', 'date' => '2025-05-10'],
                        ['title' => 'Recruter bénévoles', 'description' => 'Mobiliser les habitants pour aider à l’événement.', 'date' => '2025-05-20'],
                        ['title' => 'Créer supports communication', 'description' => 'Flyers et posts réseaux sociaux.', 'date' => '2025-06-01'],
                    ],
                ],
            ],

            'Festival de musique en plein air' => [
                [
                    'description' => 'Festival 2024 sur deux jours avec deux scènes.',
                    'start_date' => '2024-08-09',
                    'end_date' => '2024-08-09',
                    'notes' => [
                        ['title' => 'Programmation', 'note' => 'Finaliser la programmation et les horaires des groupes.'],
                        ['title' => 'Technique', 'note' => 'Réserver sonorisation, éclairage et générateurs.'],
                        ['title' => 'Accueil public', 'note' => 'Prévoir signalétique, billetterie et bénévoles.'],
                    ],
                    'tasks' => [
                        ['title' => 'Sélectionner artistes', 'description' => 'Contacter les groupes et confirmer participation.', 'date' => '2024-07-01'],
                        ['title' => 'Préparer logistique scène', 'description' => 'Installer matériel et sécurité.', 'date' => '2024-07-15'],
                        ['title' => 'Coordonner billetterie', 'description' => 'Vente et contrôle des billets.', 'date' => '2024-07-25'],
                    ],
                ],
                [
                    'description' => 'Festival 2025 avec une journée supplémentaire dédiée aux artistes émergents.',
                    'start_date' => '2025-08-08',
                    'end_date' => '2025-08-08',
                    'notes' => [
                        ['title' => 'Scène émergente', 'note' => 'Sélectionner les artistes locaux pour la journée supplémentaire.'],
                        ['title' => 'Bénévoles', 'note' => 'Recruter et former les bénévoles.'],
                        ['title' => 'Sécurité', 'note' => 'Mettre à jour le plan de sécurité et les accès.'],
                    ],
                    'tasks' => [
                        ['title' => 'Coordonner scène émergente', 'description' => 'Affecter artistes et matériel.', 'date' => '2025-07-01'],
                        ['title' => 'Former bénévoles', 'description' => 'Préparer brief et planning.', 'date' => '2025-07-10'],
                        ['title' => 'Mettre à jour sécurité', 'description' => 'Vérifier accès et barrières.', 'date' => '2025-07-20'],
                    ],
                ],
            ],

            'Brocante annuelle' => [
                [
                    'description' => 'Brocante 2025 avec plus de 150 exposants.',
                    'start_date' => '2025-05-04',
                    'end_date' => '2025-05-04',
                    'notes' => [
                        ['title' => 'Inscriptions', 'note' => 'Gérer les inscriptions et les paiements des exposants.'],
                        ['title' => 'Implantation', 'note' => 'Créer le plan des emplacements et numérotation.'],
                        ['title' => 'Circulation', 'note' => 'Prévoir barrières, déviations et stationnement.'],
                    ],
                    'tasks' => [
                        ['title' => 'Ouvrir inscriptions', 'description' => 'Mettre en ligne le formulaire pour les exposants.', 'date' => '2025-03-01'],
                        ['title' => 'Attribuer emplacements', 'description' => 'Organiser plan et numérotation.', 'date' => '2025-04-01'],
                        ['title' => 'Gérer circulation', 'description' => 'Installer barrières et déviations.', 'date' => '2025-04-20'],
                    ],
                ],
            ],

            'Soirée caritative' => [
                [
                    'description' => 'Soirée caritative 2024 au profit d’associations locales.',
                    'start_date' => '2024-11-22',
                    'end_date' => '2024-11-22',
                    'notes' => [
                        ['title' => 'Invités', 'note' => 'Envoyer les invitations aux partenaires et sponsors.'],
                        ['title' => 'Animations', 'note' => 'Prévoir discours, concert acoustique et tombola.'],
                        ['title' => 'Dons', 'note' => 'Mettre en place les moyens de paiement pour les dons.'],
                    ],
                    'tasks' => [
                        ['title' => 'Envoyer invitations', 'description' => 'Inviter sponsors et partenaires.', 'date' => '2024-10-01'],
                        ['title' => 'Organiser animations', 'description' => 'Planifier discours et spectacles.', 'date' => '2024-10-15'],
                        ['title' => 'Préparer moyens paiement', 'description' => 'Assurer collecte des dons.', 'date' => '2024-11-01'],
                    ],
                ],
                [
                    'description' => 'Soirée caritative 2025 avec dîner de gala et vente aux enchères.',
                    'start_date' => '2025-11-21',
                    'end_date' => '2025-11-21',
                    'notes' => [
                        ['title' => 'Dîner', 'note' => 'Choisir le traiteur et valider le menu.'],
                        ['title' => 'Vente aux enchères', 'note' => 'Collecter les lots et définir l’ordre de passage.'],
                        ['title' => 'Bilan financier', 'note' => 'Établir le bilan des recettes et dépenses.'],
                    ],
                    'tasks' => [
                        ['title' => 'Préparer dîner', 'description' => 'Réserver traiteur et valider menu.', 'date' => '2025-10-01'],
                        ['title' => 'Organiser enchères', 'description' => 'Préparer les lots et planning.', 'date' => '2025-10-15'],
                        ['title' => 'Clôturer bilan financier', 'description' => 'Centraliser dons et dépenses.', 'date' => '2025-11-01'],
                    ],
                ],
            ],
        ];


        $users = User::all();
        $expirationDates = [
            now()->addMonths(3),
            now()->addMonths(6),
            now()->addMonths(12),
            now()->addMonths(18),
            now()->addMonths(24),
        ];

        foreach ($projectEditions as $projectName => $editions) {
            $project = Project::where('name', $projectName)->with('organization')->first();
            $organization = $project->organization;

            if (!$project) {
                continue;
            }

            foreach ($editions as $editionData) {
                $edition = ProjectEdition::create([
                    'description' => $editionData['description'],
                    'start_date' => $editionData['start_date'],
                    'end_date' => $editionData['end_date'],
                    'project_id' => $project->id,
                ]);

                foreach ($editionData['notes'] as $noteData) {
                    Note::create([
                        'title' => $noteData['title'],
                        'note' => $noteData['note'],
                        'author_id' => $users->random()->id,
                        'project_edition_id' => $edition->id,
                        'organization_id' => $organization->id,
                    ]);
                }

                foreach ($editionData['tasks'] as $taskData) {
                    $task = Task::create([
                        'title' => $taskData['title'],
                        'description' => $taskData['description'],
                        'date' => $taskData['date'],
                        'status' => TaskStatus::Completed->value,
                        'organization_id' => $organization->id,
                    ]);

                    $assigned_by = $users->random()->id;
                    $taskUsers = $users->random(2);

                    foreach ($taskUsers as $taskUser) {
                        Assignment::create([
                            'task_id' => $task->id,
                            'user_id' => $taskUser->id,
                            'assigned_by' => $assigned_by,
                            'project_id' => null,
                            'project_edition_id' => $edition->id,
                        ]);
                    }
                }

                if ($edition->id === 5) {
                    $quantity = random_int(1, 100);

                    $stockItem = $organization->stockItems()
                        ->inRandomOrder()
                        ->first();

                    $stockLocation = $organization->stockLocations()
                        ->inRandomOrder()
                        ->first();

                    $expirationDate = $stockItem->stockCategory?->expiration_date
                        ? $expirationDates[3]
                        : null;

                    $stockLot = StockLot::create([
                        'stock_item_id' => $stockItem->id,
                        'stock_location_id' => $stockLocation->id,
                        'quantity' => $quantity,
                        'expiration_date' => $expirationDate,
                        'status' => LotStatus::InStock->value,
                        'availability' => LotAvailability::Booked->value,
                        'organization_id' => $organization->id,
                    ]);

                    StockAlert::create([
                        'type' => AlertType::ProjectEdition,
                        'stock_lot_id' => $stockLot->id,
                        'project_edition_id' => $edition->id,
                        'organization_id' => $organization->id,
                    ]);
                }
            }
        }
    }
}

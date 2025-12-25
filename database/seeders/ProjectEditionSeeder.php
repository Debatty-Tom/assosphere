<?php

namespace Database\Seeders;

use App\Models\Note;
use App\Models\Project;
use App\Models\ProjectEdition;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProjectEditionSeeder extends Seeder
{
    public function run(): void
    {
        $projectEditions = [
            'Marché de Noël' => [
                [
                    'description' => 'Marché de Noël 2024 avec nouveaux chalets et patinoire.',
                    'date' => '2024-12-14',
                    'notes' => [
                        [
                            'title' => 'Chalets',
                            'note' => 'Confirmer la location de 30 chalets et leur implantation.',
                        ],
                        [
                            'title' => 'Patinoire',
                            'note' => 'Valider le prestataire, les assurances et la consommation électrique.',
                        ],
                        [
                            'title' => 'Animations enfants',
                            'note' => 'Organiser les ateliers créatifs et les horaires du Père Noël.',
                        ],
                    ],
                ],
                [
                    'description' => 'Marché de Noël 2025 avec extension sur tout le week-end.',
                    'date' => '2025-12-13',
                    'notes' => [
                        [
                            'title' => 'Exposants',
                            'note' => 'Lancer l’appel à candidatures et sélectionner les artisans.',
                        ],
                        [
                            'title' => 'Sécurité',
                            'note' => 'Adapter le dispositif sécurité pour deux jours.',
                        ],
                        [
                            'title' => 'Communication',
                            'note' => 'Préparer affiches, réseaux sociaux et site communal.',
                        ],
                    ],
                ],
            ],

            'Fête de quartier' => [
                [
                    'description' => 'Fête de quartier 2025 avec concert et repas collectif.',
                    'date' => '2025-06-21',
                    'notes' => [
                        [
                            'title' => 'Autorisation',
                            'note' => 'Obtenir l’autorisation de la commune et bloquer la rue.',
                        ],
                        [
                            'title' => 'Restauration',
                            'note' => 'Prévoir barbecue, boissons et gestion des déchets.',
                        ],
                        [
                            'title' => 'Concert',
                            'note' => 'Confirmer le groupe local et le matériel sonore.',
                        ],
                    ],
                ],
            ],

            'Festival de musique en plein air' => [
                [
                    'description' => 'Festival 2024 sur deux jours avec deux scènes.',
                    'date' => '2024-08-09',
                    'notes' => [
                        [
                            'title' => 'Programmation',
                            'note' => 'Finaliser la programmation et les horaires des groupes.',
                        ],
                        [
                            'title' => 'Technique',
                            'note' => 'Réserver sonorisation, éclairage et générateurs.',
                        ],
                        [
                            'title' => 'Accueil public',
                            'note' => 'Prévoir signalétique, billetterie et bénévoles.',
                        ],
                    ],
                ],
                [
                    'description' => 'Festival 2025 avec une journée supplémentaire dédiée aux artistes émergents.',
                    'date' => '2025-08-08',
                    'notes' => [
                        [
                            'title' => 'Scène émergente',
                            'note' => 'Sélectionner les artistes locaux pour la journée supplémentaire.',
                        ],
                        [
                            'title' => 'Bénévoles',
                            'note' => 'Recruter et former les bénévoles.',
                        ],
                        [
                            'title' => 'Sécurité',
                            'note' => 'Mettre à jour le plan de sécurité et les accès.',
                        ],
                    ],
                ],
            ],

            'Brocante annuelle' => [
                [
                    'description' => 'Brocante 2025 avec plus de 150 exposants.',
                    'date' => '2025-05-04',
                    'notes' => [
                        [
                            'title' => 'Inscriptions',
                            'note' => 'Gérer les inscriptions et les paiements des exposants.',
                        ],
                        [
                            'title' => 'Implantation',
                            'note' => 'Créer le plan des emplacements et numérotation.',
                        ],
                        [
                            'title' => 'Circulation',
                            'note' => 'Prévoir barrières, déviations et stationnement.',
                        ],
                    ],
                ],
            ],

            'Soirée caritative' => [
                [
                    'description' => 'Soirée caritative 2024 au profit d’associations locales.',
                    'date' => '2024-11-22',
                    'notes' => [
                        [
                            'title' => 'Invités',
                            'note' => 'Envoyer les invitations aux partenaires et sponsors.',
                        ],
                        [
                            'title' => 'Animations',
                            'note' => 'Prévoir discours, concert acoustique et tombola.',
                        ],
                        [
                            'title' => 'Dons',
                            'note' => 'Mettre en place les moyens de paiement pour les dons.',
                        ],
                    ],
                ],
                [
                    'description' => 'Soirée caritative 2025 avec dîner de gala et vente aux enchères.',
                    'date' => '2025-11-21',
                    'notes' => [
                        [
                            'title' => 'Dîner',
                            'note' => 'Choisir le traiteur et valider le menu.',
                        ],
                        [
                            'title' => 'Vente aux enchères',
                            'note' => 'Collecter les lots et définir l’ordre de passage.',
                        ],
                        [
                            'title' => 'Bilan financier',
                            'note' => 'Établir le bilan des recettes et dépenses.',
                        ],
                    ],
                ],
            ],
        ];

        $users = User::all();

        foreach ($projectEditions as $projectName => $editions) {
            $project = Project::where('name', $projectName)->with('organization')->first();
            $organization = $project->organization;

            if (! $project) {
                continue;
            }

            foreach ($editions as $editionData) {
                $edition = ProjectEdition::create([
                    'description' => $editionData['description'],
                    'date' => $editionData['date'],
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
            }
        }
    }
}

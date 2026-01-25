<?php

return [
    'file_categories' => [
        'step' => 'Catégorie de fichiers',
        'label' => 'Nom',
        'color' => [
            'title' => 'Couleur',
            'select' => 'Sélectionner une couleur',
        ],
        'move_files' => [
            'step' => 'Déplacer les fichiers',
            'warning' => 'Cette catégorie contient des fichiers. Veuillez choisir une catégorie de destination.',
            'categories' => [
                'title' => 'Catégorie de destination',
                'placeholder' => 'Sélectionner une catégorie',
            ],
        ],
        'delete_form' => [
            'step' => 'Supprimer cette catégorie',
            'warning' => 'Cette catégorie ne contient pas de fichiers. Vous pouvez la supprimer.',
        ],
    ],
    'files' => [
        'step' => 'Fichier',
        'name' => [
            'title' => 'Nom',
            'help' => 'Ne spécifiez pas l’extension. Laissez vide pour utiliser le nom actuel du fichier.',
        ],
        'file' => 'Fichier',
        'description' => 'Description',
        'category' => [
            'new' => 'Nouvelle catégorie',
            'select' => 'Sélectionner une catégorie',
            'title' => 'Catégorie',
        ],
    ],
    'notes' => [
        'note_form' => [
            'step' => 'Note',
            'title' => 'Titre',
            'note' => 'Note',
            'project_select' => [
                'title' => 'Projet',
                'empty' => 'Non lié à un projet',
            ],
            'project_edition_select' => [
                'title' => 'Édition de projet',
                'empty' => 'Non lié à une édition de projet',
            ],
        ],
        'delete_form' => [
            'step' => 'Supprimer la note',
            'warning' => 'Voulez-vous vraiment supprimer cette note ? **Cette action est irréversible !**',
        ],
    ],
    'project_editions' => [
        'edition_form' => [
            'step' => 'Édition de projet',
            'date' => 'Date',
            'description' => 'Description',
        ],
        'delete_form' => [
            'step' => 'Supprimer l’édition',
            'titles' => [
                'tasks' => 'Tâches',
                'notes' => 'Notes',
                'stock' => 'Stock',
            ],
            'warning' => 'Voulez-vous vraiment supprimer cette édition de projet ? **Cette action est irréversible !**',
            'checkbox_subtitle' => 'Veuillez sélectionner les ressources suivantes qui doivent être supprimées avec l’édition de projet. Si vous ne les sélectionnez pas, vous pourrez les retrouver dans leur page d’index dédiée afin de les réassigner à une autre ressource.',
            'subtitle' => 'Ces éléments retourneront dans votre stock, vous pourrez ensuite les réassigner.',
        ],
    ],
    'projects' => [
        'project_form' => [
            'step' => 'Projet',
            'name' => 'Nom',
            'description' => 'Description',
        ],
        'delete_form' => [
            'step' => 'Archiver le projet',
            'warning' => 'Vous êtes sur le point d’archiver ce projet ainsi que toutes ses ressources associées. Vous pourrez les restaurer à tout moment.',
        ],
    ],
    'stock_categories' => [
        'category_form' => [
            'step' => 'Catégorie de stock',
            'name' => 'Nom',
            'color' => [
                'title' => 'Couleur',
                'placeholder' => 'Sélectionner une couleur',
            ],
            'expiration_date' => 'Les articles de cette catégorie ont-ils une date d’expiration ?',
        ],
        'delete_form' => [
            'step' => 'Supprimer la catégorie',
            'warning' => [
                'other' => 'Avant de supprimer cette catégorie, vous devez décider quelle autre catégorie héritera de tous les articles de celle-ci.',
                'delete' => 'Cette catégorie ne contient aucun article, vous pouvez la supprimer si vous êtes sûr.',
            ],
            'categories' => [
                'new' => 'Nouvelle catégorie',
                'placeholder' => 'Sélectionner une catégorie',
            ],
        ],
    ],
    'stock_items' => [
        'item_form' => [
            'step' => 'Article',
            'name' => 'Nom',
            'category' => [
                'title' => 'Catégorie',
                'placeholder' => 'Sélectionner une catégorie',
            ],
        ],
        'delete_form' => [
            'step' => 'Supprimer l’article',
            'warning' => 'Voulez-vous vraiment supprimer cet article ? **Cette action est irréversible !**',
        ],
        'archive_form' => [
            'step' => 'Archiver l’article',
            'warning' => 'Comme cet article possède des lots, vous pouvez uniquement l’archiver. Un article archivé ne permet plus la création de nouveaux lots. Vous pouvez restaurer un article archivé à tout moment.',
        ],
    ],
    'stock_locations' => [
        'location_form' => [
            'step' => 'Emplacement de stock',
            'name' => 'Nom',
            'address' => 'Adresse',
        ],
        'delete_form' => [
            'step' => 'Supprimer l’emplacement de stock',
            'warning' => [
                'base' => 'Avant de supprimer cet emplacement, vous devrez déplacer tous les articles qui s’y trouvent.',
                'no_location' => 'Vous devez créer un autre emplacement avant de pouvoir supprimer celui-ci.',
            ],
            'no_location' => [
                'title' => 'Pas assez d’emplacements de stock',
                'select' => 'Aucun emplacement disponible',
            ],
            'empty_location' => [
                'title' => 'Un seul autre emplacement',
                'description' => 'Tous les articles seront déplacés automatiquement.',
            ],
            'single_location' => [
                'title' => 'Cet emplacement ne contient aucun lot',
                'description' => 'Vous pouvez supprimer cet emplacement en toute sécurité.',
            ],
            'multiple_locations' => [
                'title' => 'Déplacer tous les articles en une fois',
                'description' => 'Sélectionnez un emplacement pour tout déplacer au même endroit ou définissez-le individuellement pour chaque lot.',
            ],
            'lot_select' => 'Sélectionner un nouvel emplacement',
            'global_select' => [
                'title' => 'Déplacer tous les articles vers :',
                'placeholder' => 'Sélectionner un nouvel emplacement',
            ],
        ],
    ],
    'stock_lots' => [
        'item_form' => [
            'step' => 'Lot de stock',
            'quantity' => 'Quantité',
        ],
        'delete_form' => [
            //
        ],
        'edition_form' => [
            'step' => 'Lot de stock',
            'missing' => [
                'warning' => [
                    'title' => 'Articles manquants',
                    'description' => 'Il manque :missingCount :Name. Un nouveau lot va être créé.',
                ],
                'users' => 'Sélectionnez les utilisateurs chargés de récupérer les articles manquants :',
            ],
            'used' => [
                'title' => 'Lots utilisés',
                'description' => 'Ces lots seront utilisés pour répondre à votre demande.',
            ],
        ],
        'lot_form' => [
            'step' => 'Lot de stock',
            'quantity' => 'Quantité',
            'price' => [
                'title' => 'Prix d’un article',
                'placeholder' => 'Entrer le prix d’un article',
            ],
        ],
    ],
    'tasks' => [
        'task_form' => [
            'step' => 'Tâche',
            'title' => 'Titre',
            'deadline' => 'Échéance',
            'step_two' => [
                'title' => 'Utilisateurs',
                'label' => 'Sélectionnez les utilisateurs à qui vous voulez assigner la tâche:',
            ],
            'project_select' => [
                'title' => 'Projet',
                'empty' => 'Non lié à un projet',
            ],
            'edition_select' => [
                'title' => 'Édition de projet',
                'empty' => 'Non lié à une édition de projet',
            ],
        ],
        'delete_form' => [
            'step' => 'Supprimer la tâche',
            'warning' => [
                'completed' => 'Cette tâche est terminée, vous pouvez la supprimer si vous ne souhaitez pas la conserver.',
                'pending' => 'La suppression de cette tâche est définitive. Comme elle n’a pas encore été complétée, assurez-vous de ne plus en avoir besoin avant de la supprimer.',
            ],
        ],
    ],
    'users' => [
        'user_form' => [
            'step' => 'Modifier l’utilisateur',
            'name' => [
                'title' => 'Nom',
                'placeholder' => 'Nom',
            ],
            'email' => [
                'title' => 'Email',
                'placeholder' => 'Email',
            ],
            'password' => 'Mot de passe',
        ],
        'form' => [
            'step' => 'Nouvel utilisateur',
            'description' => 'La création d’un nouvel utilisateur enverra un email d’invitation afin qu’il définisse son mot de passe.',
            'name' => [
                'title' => 'Nom',
                'placeholder' => 'Nom',
            ],
            'email' => [
                'title' => 'Email',
                'placeholder' => 'Email',
            ],
        ],
    ],
];

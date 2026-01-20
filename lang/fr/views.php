<?php

return [
    'dashboard' => [
        'welcome' => 'Bienvenue :name',
        'edition' => 'Prochaine édition',
        'no_edition' => 'Il n’y a pas d’édition prévue prochainement',
        'no_task' => 'Il n’y a pas de tâche en attente',
        'side' => [
            'title' => 'Informations sur l’organisation',
            'created_at' => 'Créé',
            'created_by' => 'Créé par',
            'members' => 'Nombre de membres :',
            'projects' => 'Nombre de projets :',
            'tasks' => 'Tâches en attente :',
        ],
        'cards' => [
            'items' => 'Articles disponibles'
        ],
    ],
    'notes' => [
        'side' => [
            'author' => 'Auteur',
            'project' => 'Projet lié',
            'edition' => 'Édition de projet liée',
        ],
    ],
    'project_editions' => [
        'main' => [
            'label' => 'Tableau de bord',
            'notes' => 'Notes',
            'tasks' => 'Tâches',
        ],
        'notes' => [
            'label' => 'Toutes les notes de l’édition du projet',
        ],
        'tasks' => [
            'label' => 'Toutes les tâches de l’édition du projet',
        ],
    ],
    'projects' => [
        'main' => [
            'label' => 'Tableau de bord',
            'editions' => 'Éditions',
            'notes' => 'Notes',
            'tasks' => 'Tâches',
        ],
        'notes' => [
            'label' => 'Toutes les notes du projet',
        ],
        'tasks' => [
            'label' => 'Toutes les tâches du projet',
        ],
    ],
    'stock_categories' => [
        'items' => 'Articles en stock',
        'category' => [
            'title' => 'Données de la catégorie',
            'name' => 'Nom de la catégorie :',
            'color' => 'Couleur :',
            'expire' => 'Expire :',
        ]
    ],
    'stock_items' => [
        'lots' => 'Lots de stock',
        'item' => [
            'title' => 'Données de l’article',
            'category' => 'Catégorie :',
            'name' => 'Nom de l’article :',
            'count' => 'Quantité totale de l’article :',
            'alerts' => 'Alertes',
        ],
    ],
    'stock_locations' => [
        'lots' => 'Lots de stock',
        'data' => [
            'title' => 'Données du lieu',
            'name'=> 'Nom du lieu :',
            'address' => 'Adresse du lieu :',
        ]
    ],
    'stock_lot' => [
        'side' => [
            'title' => 'Informations',
            'quantity' => 'Quantité :',
            'price' => [
                'unit' => 'Prix unitaire :',
                'total' => 'Total :',
            ],
            'expiration' => 'Date de expiration :',
            'location' => 'Emplacement :',
            'status' => [
                'title' => 'Statut du lot',
                'button' => 'Valider l’achat'
            ],
        ],
        'linked' => [
            'edition' => 'L’édition de projet liée',
        ]
    ],
    'stock' => [
        'label' => 'Stock',
        'main' => [
            'label' => 'Tableau de bord',
            'alerts' => 'Alertes et notifications',
            'locations' => 'Emplacements de stock',
            'data' => 'Quelques informations',
            'cards' => [
                'items' => 'Articles totaux',
                'categories' => 'Catégories',
                'locations' => 'Emplacements',
                'alerts' => 'Alertes',
            ]
        ],
        'items' => [
            'label' => 'Articles',
        ],
        'categories' => [
            'label' => 'Catégories',
        ],
        'locations' => [
            'label' => 'Emplacements',
        ]
    ],
    'tasks' => [
        'status' => 'Statut de la tâche',
        'complete' => 'Terminer la tâche',
        'assigned_to' => 'Assignée à',
        'assigned_by' => 'Assignée par',
        'linked' => [
            'project' => 'Projet lié',
            'edition' => 'Édition de projet liée',
        ],
    ],
    'users' => [
        'created_at' => 'Membre depuis :time',
    ]
];

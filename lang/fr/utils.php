<?php

return [
    'buttons' => [
        'delete' => 'Supprimer',
        'archive' => 'Archiver',
        'new' => 'Ajouter',
        'next' => 'Suivant',
        'edit' => 'Modifier',
        'restore' => 'Restaurer',
        'see_all' => 'Voir tout',
    ],
    'colors' => [
        'red' => 'rouge',
        'green' => 'vert',
        'blue' => 'bleu',
        'yellow' => 'jaune',
        'purple' => 'violet',
    ],
    'task_status' => [
        'pending' => 'En attente',
        'completed' => 'Terminée',
    ],
    'alerts' => [
        'low_stock' => [
            'title' => 'Stock faible:',
            'description' => 'Il ne reste que :item_count :name',
        ],
        'expiration' => [
            'title' => 'Articles bientôt périmés:',
            'description' => ':quantity :name expirent :expiration_date',
        ],
        'project_edition' => [
            'title' => 'Articles manquants:',
            'description' => 'Il reste encore :quantity :name à acheter',
        ]
    ],
    'items_select' => [
        'title' => 'Article à ajouter',
        'placeholder' => 'Sélectionner un article',
        'locations' => [
            'title' => 'Sélectionner un emplacement',
            'placeholder' => 'Sélectionner un emplacement',
        ],
        'expiration' => 'Date d’expiration',
    ],
    'user_select' => [
        'role' => [
            'title' => 'Rôle',
            'save' => 'Sélectionner un rôle pour cet utilisateur',
            'update' => 'Sélectionner un rôle si vous souhaitez modifier',
        ]
    ],
    'availability' => [
        'available' => 'Disponible',
        'booked' => 'Réservé',
        'sold' => 'Vendu',
    ],
    'lot_status' => [
        'in_stock' => 'En stock',
        'to_buy' => 'Á acheter',
    ],
    'no_resource' => [
        'task' => 'Il n’y a pas de tâche en attente',
        'note' => 'Il n’y a pas de note',
        'alert' => 'Il n’y a rien à montrer pour le moment',
    ],
    'lot_task' => [
        'title' => 'Acheter :count :name',
        'description' => 'Vous devez aller acheter :count :name Pour l’édition: :project_edition',
    ],
    'organization' => [
        'success' => 'L’organisation a bien été créée et vous avez été ajouté comme administrateur. Vous avez reçu un mail pour vous connecter a votre nouvelle organisation.'
    ]
];

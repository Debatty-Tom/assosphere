<?php

return [
    'buttons' => [
        'delete' => 'Delete',
        'archive' => 'Archive',
        'new' => 'New',
        'next' => 'Next',
        'edit' => 'Edit',
        'restore' => 'Restore',
        'see_all' => 'See all',
    ],
    'colors' => [
        'red' => 'red',
        'green' => 'green',
        'blue' => 'blue',
        'yellow' => 'yellow',
        'purple' => 'purple',
    ],
    'task_status' => [
        'pending' => 'pending',
        'completed' => 'completed',
    ],
    'alerts' => [
        'low_stock' => [
            'title' => 'low stock',
            'description' => 'There is only :item_count :name',
        ],
        'expiration' => [
            'title' => 'Nearly expired items',
            'description' => ':quantity :name expire in :expiration_date',
        ],
        'project_edition' => [
            'title' => 'Missing items',
            'description' => 'There is still :quantity :name to buy',
        ]
    ],
    'items_select' => [
        'title' => 'The item you want to add',
        'placeholder' => 'Select an item',
        'locations' => [
            'title' => 'Select a location',
            'placeholder' => 'Select a location',
        ],
        'expiration' => 'Expiration date',
    ],
    'user_select' => [
        'role' => [
            'title' => 'Role',
            'save' => 'Select a role for this user',
            'update' => 'Select a role if you want to edit',
        ]
    ],
    'availability' => [
        'available' => 'Available',
        'booked' => 'Booked',
        'sold' => 'Sold',
    ],
    'lot_status' => [
        'in_stock' => 'In stock',
        'to_buy' => 'To buy',
    ],
    'no_resource' => [
        'task' => 'There is no pending task',
        'note' => 'There is no note',
        'alert' => 'There is no nothing here, please add a new one',
    ],
    'lot_task' => [
        'title' => 'Get :count :name',
        'description' => 'You need to get :count :name for the project edition: :project_edition',
    ],
    'organization' => [
        'success' => 'Organization created successfully, you have been add as administrator. Please check your mails to login to your new organization.'
    ]
];

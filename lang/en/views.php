<?php

return [
    'dashboard' => [
        'welcome' => 'Welcome :name',
        'edition' => 'Next edition',
        'no_edition' => 'No next edition',
        'no_task' => 'No pending tasks',
        'side' => [
            'title' => 'Organization’s data',
            'created_at' => 'Created',
            'created_by' => 'Created by',
            'members' => 'Members count :',
            'projects' => 'Projects count :',
            'tasks' => 'Pending tasks :',
        ],
        'cards' => [
            'items' => 'Available items'
        ],
    ],
    'notes' => [
        'side' => [
            'author' => 'Author',
            'project' => 'Linked project',
            'edition' => 'Linked project edition',
        ],
    ],
    'project_editions' => [
        'main' => [
            'label' => 'Dashboard',
            'notes' => 'Notes',
            'tasks' => 'Tasks',
        ],
        'notes' => [
            'label' => 'All project edition’s notes',
        ],
        'tasks' => [
            'label' => 'All project edition’s tasks',
        ],
    ],
    'projects' => [
        'main' => [
            'label' => 'Dashboard',
            'editions' => 'Editions',
            'notes' => 'Notes',
            'tasks' => 'Tasks',
        ],
        'notes' => [
            'label' => 'All project’s notes',
        ],
        'tasks' => [
            'label' => 'All project’s tasks',
        ],
    ],
    'stock_categories' => [
        'items' => 'Stock items',
        'category' => [
            'title' => 'Category data',
            'name' => 'Category name:',
            'color' => 'Color:',
            'expire' => 'Expires:'
            ]
    ],
    'stock_items' => [
        'lots' => 'Stock lots',
        'item' => [
            'title' => 'Item data',
            'category' => 'Category:',
            'name' => 'Item name:',
            'count' => 'Total item count:',
        ],
        'alerts' => 'Alerts',
    ],
    'stock_locations' => [
        'lots' => 'Stock lots',
        'data' => [
            'title' => 'Location data',
            'name'=> 'Location name:',
            'address' => 'Location address:',
        ]
    ],
    'stock_lot' => [
        'side' => [
            'title' => 'Informations',
            'quantity' => 'Quantity :',
            'price' => [
                'unit' => 'Item price :',
                'total' => 'Total :',
            ],
            'expiration' => 'Expiration date :',
            'location' => 'Location :',
            'status' => [
                'title' => 'Lot statut',
                'button' => 'Confirm buy'
            ],
        ],
        'linked' => [
            'edition' => 'Linked edition',
        ]
    ],
    'stock' => [
        'label' => 'Stock',
        'main' => [
            'label' => 'Dashboard',
            'alerts' => 'Alerts and Notifications',
            'locations' => 'Stock locations',
            'data' => 'Some datas',
            'cards' => [
                'items' => 'Total items',
                'categories' => 'Categories',
                'locations' => 'Locations',
                'alerts' => 'Alerts',
            ]
        ],
        'items' => [
            'label' => 'Items',
        ],
        'categories' => [
            'label' => 'Categories',
        ],
        'locations' => [
            'label' => 'Locations',
        ]
    ],
    'tasks' => [
        'status' => 'Task status',
        'complete' => 'Complete tasks',
        'assigned_to' => 'Assigned to',
        'assigned_by' => 'Assigned by',
        'linked' => [
            'project' => 'Linked project',
            'edition' => 'Linked project edition',
        ],
    ],
    'users' => [
        'created_at' => 'Member since :time',
    ]
];

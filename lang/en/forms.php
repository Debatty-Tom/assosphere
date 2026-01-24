<?php

return [
    'file_categories' => [
        'step' => 'File Category',
        'label' => 'Label',
        'color' => [
            'title' => 'Color',
            'select' => 'Select a color',
        ],
        'move_files' => [
            'step' => 'Move files',
            'warning' => 'There are some files in this category. You have to move them to delete this category.',
            'categories' => [
                'title' => 'Move to this category',
                'placeholder' => 'Select a category',
            ],
        ],
        'delete_form' => [
            'step' => 'Delete this category',
            'warning' => 'This category don’t have any files, you can delete it.',
        ],
    ],
    'files' => [
        'step' => 'File',
        'name' => [
            'title' => 'Name',
            'help' => 'Ne spécifiez pas l’extension. Laissez vide pour utiliser le nom actuel du fichier.',
        ],
        'file' => 'File',
        'description' => 'Description',
        'category' => [
            'new' => 'New category',
            'select' => 'Select a category',
            'title' => 'Category',
        ]
    ],
    'notes' => [
        'note_form' => [
            'step' => 'Note',
            'title' => 'Title',
            'note' => 'Note',
            'project_select' => [
                'title' => 'Project',
                'empty' => 'Not link to a project',
            ],
            'project_edition_select' => [
                'title' => 'Project Edition',
                'empty' => 'Not link to a project edition',
            ],
        ],
        'delete_form' => [
            'step' => 'Delete note',
            'warning' => 'Do you really want to delete this note ? **Cette action est irréversible !**'
        ],
    ],
    'project_editions' => [
        'edition_form' => [
            'step' => 'Project Edition',
            'date' => 'Date',
            'description' => 'Description',
        ],
        'delete_form' => [
            'step' => 'Delete edition',
            'titles' => [
                'tasks' => 'Tasks',
                'notes' => 'Notes',
                'stock' => 'Stock',
            ],
            'warning' => 'Do you really want to delete this project edition ? **Cette action est irréversible !**',
            'checkbox_subtitle' => 'Please select the following resource that must be deleted with the project edition. If you don‘t select them, you will be able to find them in there dedicated index page to reassign them to another resource.',
            'subtitle' => 'These items will return to your storage, you can now reassign them.',
        ],
    ],
    'projects' => [
        'project_form' => [
            'step' => 'Project',
            'name' => 'Name',
            'description' => 'Description',
        ],
        'delete_form' => [
            'step' => 'Archive project',
            'warning' => 'You are gonna archive this project and all his linked resources. You can restore them when you want.'
        ]
    ],
    'stock_categories' => [
        'category_form' => [
            'step' => 'Stock category',
            'name' => 'Name',
            'color' => [
                'title' => 'Color',
                'placeholder' => 'Select a color',
            ],
            'expiration_date' => 'Does this category items have an expiration date',
        ],
        'delete_form' => [
            'step' => 'Delete category',
            'warning' => [
                'other' => 'Before deleting this category, you need to decide wich other category will herit all this category items',
                'delete' => 'This category doesn’t have any items, you can delete it if you are sure.',
            ],
            'categories' => [
                'new' => 'New category',
                'placeholder' => 'Select a category',
            ]
        ],
    ],
    'stock_items' => [
        'item_form' => [
            'step' => 'Item',
            'name' => 'Name',
            'category' => [
                'title' => 'Category',
                'placeholder' => 'Select a category',
            ]
        ],
        'delete_form' => [
            'step' => 'Delete item',
            'warning' => 'Do you really want to delete this item ? **Cette action est irréversible !**'
        ],
        'archive_form' => [
            'step' => 'Archive item',
            'warning' => 'Because this item has some lots, you can only archive it. If an item is archived, you can no longer create lots from it. You can restore an archived item when you want!'
        ],
    ],
    'stock_locations' => [
        'location_form' => [
            'step' => 'Stock location',
            'name' => 'Name',
            'address' => 'Address',
        ],
        'delete_form' => [
            'step' => 'Delete stock location',
            'warning' => [
                'base' => 'Before deleting this location, you will need to move all the location’s items',
                'no_location' => 'You must create another location before deleting this one.'
            ],
            'no_location' => [
                'title' => 'Not enough stock locations',
                'select' => 'No Location to choose',
            ],
            'empty_location' => [
                'title' => 'Only one other location',
                'description' => 'All items will be moved automatically.',
            ],
            'single_location' => [
                'title' => 'This location has no stock lots',
                'description' => 'You can safely delete this location.',
            ],
            'multiple_locations' => [
                'title' => 'Move all items at once',
                'description' => 'Select a location to move everything to the same place or define it for each lot.',
            ],
            'lot_select' => 'Select a new location',
            'global_select' => [
                'title' => 'Move all items to:',
                'placeholder' => 'Select a new location',
            ],
        ]
    ],
    'stock_lots' => [
        'item_form' => [
            'step' => 'Stock lot',
            'quantity' => 'Quantity',
        ],
        'delete_form' => [
            //
        ],
        'edition_form' => [
            'step' => 'Stock lot',
            'missing' => [
                'warning' => [
                    'title' => 'Missing items',
                    'description' => 'There are :missingCount :Name missing. A new lot will be created.',
                ],
                'users' => 'Select the users you want to get the missing items:'
            ],
            'used' => [
                'title' => 'Used lots',
                'description' => 'These lots will be used to match your request.',
            ]
        ],
        'lot_form' => [
            'step' => 'Stock lot',
            'quantity' => 'Quantity',
            'price' => [
                'title' => 'Price',
                'placeholder' => 'Select one item price',
            ],
        ]
    ],
    'tasks' => [
        'task_form' => [
            'step' => 'Task',
            'title' => 'Title',
            'deadline' => 'Deadline',
            'step_two' => [
                'title' => 'Users',
                'label' => 'Select the users you want to assign the task to:',
            ],
            'project_select' => [
                'title' => 'Project',
                'empty' => 'Not link to a project',
            ],
            'edition_select' => [
                'title' => 'Project Edition',
                'empty' => 'Not link to a project edition',
            ],
        ],
        'delete_form' => [
            'step' => 'Delete task',
            'warning' => [
                'completed' => 'This task has been completed, you can delete it if you don‘t want to keep it.',
                'pending' => 'Deleting this task is permanent. Because nobody completed it yet, make sure you don‘t need it anymore before deleting it.',
            ]
        ],
    ],
    'users' => [
        'user_form' => [
            'step' => 'Edit user',
            'name' => [
                'title' => 'Name',
                'placeholder' => 'Name',
            ],
            'email' => [
                'title' => 'Email',
                'placeholder' => 'Email',
            ],
            'password' => 'Password',
        ],
        'form' => [
            'step' => 'New user',
            'description' => 'Create a new user will send an email to invite the new user to change the password',
            'name' => [
                'title' => 'Name',
                'placeholder' => 'Name',
            ],
            'email' => [
                'title' => 'Email',
                'placeholder' => 'Email',
            ],
        ],
    ]
];

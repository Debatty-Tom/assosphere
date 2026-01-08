<?php

namespace App\Hiker\Chrome;

use App\Hiker\Resources\FileCategories\FileCategory;
use App\Hiker\Resources\Files\File;
use App\Hiker\Resources\Notes\Note;
use App\Hiker\Resources\ProjectEditions\ProjectEdition;
use App\Hiker\Resources\Projects\Project;
use App\Hiker\Resources\Roles\Role;
use App\Hiker\Resources\StockCategories\StockCategory;
use App\Hiker\Resources\StockItems\StockItem;
use App\Hiker\Resources\StockLocations\StockLocation;
use App\Hiker\Resources\StockLots\StockLot;
use App\Hiker\Resources\Tasks\Task;
use App\Hiker\Resources\Users\User;
use Hiker\Components\Search\SearchContext;
use Hiker\Components\Search\SearchConstructor;

class Search extends SearchConstructor
{
    /**
     * Return the search contexts
     */
    protected function contexts() : array
    {
        return [
            SearchContext::make('*', 'Everything')
                ->default()
                ->resources([
                    File::class,
                    FileCategory::class,
                    Note::class,
                    ProjectEdition::class,
                    Project::class,
                    Role::class,
                    StockCategory::class,
                    StockItem::class,
                    StockLot::class,
                    StockLocation::class,
                    Task::class,
                    User::class,
                ]),

            SearchContext::make('files', 'Files')
                ->resource(File::class),

            SearchContext::make('file_categories', 'File categories')
                ->resource(FileCategory::class),

            SearchContext::make('notes', 'Notes')
                ->resource(Note::class),

            SearchContext::make('projects', 'Projects')
                ->resource(Project::class),

            SearchContext::make('roles', 'Roles')
                ->resource(Role::class),

            SearchContext::make('project_editions', 'Project editions')
                ->resource(ProjectEdition::class),

            SearchContext::make('stock_categories', 'Stock categories')
                ->resource(StockCategory::class),

            SearchContext::make('stock_items', 'Stock items')
                ->resource(StockItem::class),

            SearchContext::make('stock_lots', 'Stock lots')
                ->resource(StockLot::class),

            SearchContext::make('tasks', 'Tasks')
                ->resource(Task::class),
        ];
    }
}

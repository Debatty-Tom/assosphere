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
use Hiker\Components\Search\SearchItem;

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
                    StockCategory::class,
                    StockItem::class,
                    StockLot::class,
                    StockLocation::class,
                    Task::class,
                    User::class,
                ]),

            SearchContext::make('users', 'users')
                ->resources([User::class]),

            SearchContext::make('projects', 'Projects')
                ->resources([Project::class]),

            SearchContext::make('project_editions', 'Project editions')
                ->resources([ProjectEdition::class]),

            SearchContext::make('stock_items', 'Stock items')
                ->resources([StockItem::class]),

            SearchContext::make('stock_categories', 'Stock categories')
                ->resources([StockCategory::class]),

            SearchContext::make('stock_locations', 'Stock locations')
                ->resources([StockLocation::class]),

            SearchContext::make('stock_lots', 'Stock lots')
                ->resources([StockLot::class]),

            SearchContext::make('tasks', 'Tasks')
                ->resources([Task::class]),

            SearchContext::make('notes', 'Notes')
                ->resources([Note::class]),

            SearchContext::make('files', 'Files')
                ->resources([File::class]),

            SearchContext::make('file_categories', 'File categories')
                ->resources([FileCategory::class]),
        ];
    }

    public function recent(): array
    {
        $cacheKey = auth()->user()->id.'_search';

        if ($searches = cache($cacheKey)) {
            $searches = array_reverse(json_decode($searches));
        } else {
            $searches = [];
        }

        return array_map(function ($search) {
            return SearchItem::make($search->raw, $search->context);
        }, $searches);
    }
}

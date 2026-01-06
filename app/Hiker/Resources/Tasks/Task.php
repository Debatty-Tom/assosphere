<?php

namespace App\Hiker\Resources\Tasks;

use Hiker\Components\Icon\Icon;
use Hiker\Resource;
use Illuminate\Database\Eloquent\Builder;

class Task extends Resource
{
    /**
     * Get the resource singular display label
     */
    public static function singularLabel(): string
    {
        return __('resources.tasks.singular');
    }

    /**
     * Get the resource plural display label
     */
    public static function pluralLabel(): string
    {
        return __('resources.tasks.plural');
    }

    /**
     * Get the resource's default icon
     */
    public static function icon(): Icon
    {
        return Icon::make('clipboard');
    }

    /**
     * Get the full list of available columns for display
     */
    public static function getAvailableColumns(): array
    {
        return [
            Attributes\Title::class,
            Attributes\Description::class,
            Attributes\Date::class,
            Attributes\AssignedBy::class,
            Attributes\AssignedTo::class,
            Attributes\Status::class,
        ];
    }

    /**
     * Get the columns to be displayed by default
     */
    public static function getDefaultColumns(): array
    {
        return ['title', 'description', 'date', 'assigned_by', 'assigned_to', 'status'];
    }

    /**
     * Get the default order by config
     */
    public static function getDefaultOrderColumn(): string
    {
        return 'title';
    }

    public static function getDefaultOrderDirection(): string
    {
        return 'desc';
    }

//    public static function indexQuery($query): Builder
//    {
//        return $query->where('tasks.organization_id', auth()->user()?->currentOrganization?->id);
//    }
}

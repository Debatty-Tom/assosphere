<?php

namespace App\Hiker\Resources\Projects;

use Hiker\Components\Icon\Icon;
use Hiker\Resource;
use Illuminate\Database\Eloquent\Builder;

class Project extends Resource
{
    /**
     * Get the resource singular display label
     */
    public static function singularLabel(): string
    {
        return __('resources.projects.singular');
    }

    /**
     * Get the resource plural display label
     */
    public static function pluralLabel(): string
    {
        return __('resources.projects.plural');
    }

    /**
     * Get the resource's default icon
     */
    public static function icon(): Icon
    {
        return Icon::make('chart-pie');
    }

    /**
     * Get the full list of available columns for display
     */
    public static function getAvailableColumns(): array
    {
        return [
            Attributes\Name::class,
            Attributes\Description::class,
        ];
    }

    /**
     * Get the columns to be displayed by default
     */
    public static function getDefaultColumns(): array
    {
        return ['name', 'description', 'created_at'];
    }

    /**
     * Get the default order by config
     */
    public static function getDefaultOrderColumn(): string
    {
        return 'created_at';
    }

    public static function getDefaultOrderDirection(): string
    {
        return 'desc';
    }

    public static function indexQuery($query): Builder
    {
        return $query->where('projects.organization_id', auth()->user()?->currentOrganization?->id)->withTrashed();
    }
}

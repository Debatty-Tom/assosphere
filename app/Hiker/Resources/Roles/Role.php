<?php

namespace App\Hiker\Resources\Roles;

use Hiker\Resource;
use Hiker\Components\Icon\Icon;
use Illuminate\Database\Eloquent\Builder;

class Role extends Resource
{
    /**
     * Get the resource singular display label
     */
    public static function singularLabel(): string
    {
        return __('resources.role.singular');
    }

    /**
     * Get the resource plural display label
     */
    public static function pluralLabel(): string
    {
        return __('resources.roles.singular');
    }

    /**
     * Get the resource's default icon
     */
    public static function icon(): Icon
    {
        return Icon::make('shield');
    }

    /**
     * Get the full list of available columns for display
     */
    public static function getAvailableColumns(): array
    {
        return [
            Attributes\Name::class,
            Attributes\Users::class
        ];
    }

    /**
     * Get the columns to be displayed by default
     */
    public static function getDefaultColumns(): array
    {
        return ['name', 'users'];
    }

    /**
     * Get the default order by config
     */
    public static function getDefaultOrderColumn(): string
    {
        return 'name';
    }

    public static function indexQuery($query): Builder
    {
        return $query->where('roles.organization_id', auth()->user()?->currentOrganization?->id);
    }
}

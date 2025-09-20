<?php

namespace App\Hiker\Resources\Talks;

use Hiker\Resource;
use Hiker\Components\Icon\Icon;
use Hiker\Views\Component;
use Illuminate\Contracts\Database\Eloquent\Builder;

class Talk extends Resource
{
    /**
     * Get the resource singular display label
     */
    public static function singularLabel(): string
    {
        return 'Talk';
    }

    /**
     * Get the resource plural display label
     */
    public static function pluralLabel(): string
    {
        return 'Talks';
    }

    /**
     * Get the resource's default icon
     */
    public static function icon(): Icon
    {
        return Icon::make('calendar');
    }

    /**
     * Get the full list of available columns for display
     */
    public static function getAvailableColumns(): array
    {
        return [
            Attributes\Name::class,
            Attributes\Speaker::class,
            Attributes\Description::class,
            Attributes\StartsAt::class,
            Attributes\EndsAt::class,
        ];
    }

    /**
     * Get the columns to be displayed by default
     */
    public static function getDefaultColumns(): array
    {
        return ['name', 'speaker', 'starts_at', 'ends_at'];
    }

    /**
     * Get the default order by config
     */
    public static function getDefaultOrderColumn(): string
    {
        return 'starts_at';
    }

    /**
     * Prepare an Index Query for the resource.
     */
    public static function searchQuery(Builder $query, $terms): Builder
    {
        return $query->where('name', 'LIKE', '%'.$terms.'%');
    }

    /**
     * Get the component to use when displaying quick search results
     */
    public function searchResultComponent(string $search): Component
    {
        return parent::searchResultComponent($search)
            ->label($this->model()->name)
            ->secondary($this->model()->speaker->name);
    }
}

<?php

namespace App\Hiker\Resources\Speakers;

use Hiker\Resource;
use Hiker\Components\Icon\Icon;
use Hiker\Views\Component;
use Illuminate\Contracts\Database\Eloquent\Builder;

class Speaker extends Resource
{
    /**
     * Get the resource singular display label
     */
    public static function singularLabel(): string
    {
        return 'Speaker';
    }

    /**
     * Get the resource plural display label
     */
    public static function pluralLabel(): string
    {
        return 'Speakers';
    }

    /**
     * Get the resource's default icon
     */
    public static function icon(): Icon
    {
        return Icon::make('emoji-happy');
    }

    /**
     * Get the full list of available columns for display
     *
     * @return array
     */
    public static function getAvailableColumns(): array
    {
        return [
            Attributes\Name::class,
            Attributes\Bio::class,
            Attributes\Url::class,
            Attributes\CreatedAt::class,
            Attributes\UpdatedAt::class,
        ];
    }

    /**
     * Get the columns to be displayed by default
     *
     * @return array
     */
    public static function getDefaultColumns(): array
    {
        return ['name', 'bio', 'url', 'updated_at'];
    }

    /**
     * Get the default order by config
     *
     * @return string
     */
    public static function getDefaultOrderColumn(): string
    {
        return 'name';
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
            ->secondary($this->model()->bio);
    }
}

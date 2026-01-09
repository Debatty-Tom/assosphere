<?php

namespace App\Hiker\Resources\Tasks;

use Hiker\Components\Fields\Select\Item;
use Hiker\Components\Icon\Icon;
use Hiker\Resource;
use Hiker\Views\Component;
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

    public static function searchQuery(Builder $query, $terms): Builder
    {
        return $query
            ->where('tasks.organization_id', auth()->user()->currentOrganization->id)
            ->where(function ($q) use ($terms) {
                $q->where('title', 'LIKE', '%' . $terms . '%')
                    ->orWhere('description', 'LIKE', '%' . $terms . '%')
                    ->orWhere('date', 'LIKE', '%' . $terms . '%')
                    ->orWhere('status', 'LIKE', '%' . $terms . '%');
            });
    }

    public function searchResultComponent(string $search): Component
    {
        return Item::make()
            ->label(self::singularLabel())
            ->secondary($this->title)
            ->icon(static::icon())
            ->read($this);
    }
}

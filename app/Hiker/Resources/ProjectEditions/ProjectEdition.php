<?php

namespace App\Hiker\Resources\ProjectEditions;

use Hiker\Components\Fields\Select\Item;
use Hiker\Components\Icon\Icon;
use Hiker\Components\Text\Text;
use Hiker\Resource;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;

class ProjectEdition extends Resource
{
    /**
     * Get the resource singular display label
     */
    public static function singularLabel(): string
    {
        return __('resources.project_editions.singular');
    }

    /**
     * Get the resource plural display label
     */
    public static function pluralLabel(): string
    {
        return __('resources.project_editions.plural');
    }

    /**
     * Get the resource's default icon
     */
    public static function icon(): Icon
    {
        return Icon::make('box');
    }

    /**
     * Get the full list of available columns for display
     */
    public static function getAvailableColumns(): array
    {
        return [
            Attributes\Date::class,
            Attributes\Description::class,
            Attributes\CreatedAt::class,
            Attributes\UpdatedAt::class,
        ];
    }

    /**
     * Get the columns to be displayed by default
     */
    public static function getDefaultColumns(): array
    {
        return ['date', 'description', 'created_at', 'updated_at'];
    }

    /**
     * Get the default order by config
     */
    public static function getDefaultOrderColumn(): string
    {
        return 'date';
    }

    public static function getDefaultOrderDirection(): string
    {
        return 'desc';
    }

    public static function searchQuery(Builder $query, $terms): Builder
    {
        return $query
            ->select('project_editions.*')
            ->join('projects', 'projects.id', '=', 'project_editions.project_id')
            ->where('projects.organization_id', auth()->user()->currentOrganization->id)
            ->where(function ($q) use ($terms) {
                $q->where('project_editions.description', 'LIKE', '%' . $terms . '%')
                    ->orWhere('project_editions.date', 'LIKE', '%' . $terms . '%');
            });
    }

    public function searchResultComponent(string $search): Component
    {
        return Item::make()
            ->label(self::singularLabel())
            ->secondary("{$this->project->name} - {$this->date->format('d-m-Y')}")
            ->icon(static::icon())
            ->read($this);
    }
}

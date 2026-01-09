<?php

namespace App\Hiker\Resources\Notes;

use Hiker\Components\Fields\Select\Item;
use Hiker\Components\Icon\Icon;
use Hiker\Components\Text\Text;
use Hiker\Resource;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;

class Note extends Resource
{
    /**
     * Get the resource singular display label
     */
    public static function singularLabel(): string
    {
        return __('resources.notes.singular');
    }

    /**
     * Get the resource plural display label
     */
    public static function pluralLabel(): string
    {
        return __('resources.notes.plural');
    }

    /**
     * Get the resource's default icon
     */
    public static function icon(): Icon
    {
        return Icon::make('pencil');
    }

    /**
     * Get the full list of available columns for display
     */
    public static function getAvailableColumns(): array
    {
        return [
            Attributes\Title::class,
            Attributes\Author::class,
            Attributes\Note::class,
        ];
    }

    /**
     * Get the columns to be displayed by default
     */
    public static function getDefaultColumns(): array
    {
        return ['title', 'author', 'note'];
    }

    /**
     * Get the default order by config
     */
    public static function getDefaultOrderColumn(): string
    {
        return 'id';
    }

    public static function indexQuery($query): Builder
    {
        return $query->where('notes.organization_id', auth()->user()?->currentOrganization?->id);
    }

    public static function searchQuery(Builder $query, $terms): Builder
    {
        return $query
            ->where('notes.organization_id', auth()->user()->currentOrganization->id)
            ->where(function ($q) use ($terms) {
                $q->where('title', 'LIKE', '%' . $terms . '%')
                    ->orWhere('note', 'LIKE', '%' . $terms . '%');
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

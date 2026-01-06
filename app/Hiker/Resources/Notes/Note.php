<?php

namespace App\Hiker\Resources\Notes;

use Hiker\Components\Icon\Icon;
use Hiker\Components\Text\Text;
use Hiker\Resource;
use Hiker\Structures\Archive\Attribute;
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
        return Icon::make('document-edit');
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
}

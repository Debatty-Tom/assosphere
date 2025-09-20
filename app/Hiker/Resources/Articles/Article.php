<?php

namespace App\Hiker\Resources\Articles;

use Hiker\Components\Icon\Icon;
use Hiker\Components\Text\Text;
use Hiker\Resource;
use Hiker\Structures\Archive\Attribute;

class Article extends Resource
{
    /**
     * Get the resource singular display label
     */
    public static function singularLabel(): string
    {
        return 'Article';
    }

    /**
     * Get the resource plural display label
     */
    public static function pluralLabel(): string
    {
        return 'Articles';
    }

    /**
     * Get the resource's default icon
     *
     * @return null|string
     */
    public static function icon()
    {
        return Icon::make('document-edit');
    }

    /**
     * Get the full list of available columns for display
     *
     * @return array
     */
    public static function getAvailableColumns(): array
    {
        return [
            Attributes\Title::class,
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
        return ['title', 'created_at', 'updated_at'];
    }

    /**
     * Get the default order by config
     *
     * @return string
     */
    public static function getDefaultOrderColumn(): string
    {
        return 'created_at';
    }

    /**
     * Get the default order by config
     *
     * @return string
     */
    public static function getDefaultOrderDirection(): string
    {
        return 'desc';
    }
}

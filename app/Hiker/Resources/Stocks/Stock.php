<?php

namespace App\Hiker\Resources\Stocks;

use Hiker\Components\Icon\Icon;
use Hiker\Components\Text\Text;
use Hiker\Resource;
use Hiker\Structures\Archive\Attribute;

class Stock extends Resource
{
    /**
     * Get the resource singular display label
     */
    public static function singularLabel(): string
    {
        return 'Stock';
    }

    /**
     * Get the resource plural display label
     */
    public static function pluralLabel(): string
    {
        return 'Stocks';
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
            Attribute::make('id', 'ID', function ($resource) {
                return Text::make($resource->id);
            }),
        ];
    }

    /**
     * Get the columns to be displayed by default
     */
    public static function getDefaultColumns(): array
    {
        return ['id'];
    }

    /**
     * Get the default order by config
     */
    public static function getDefaultOrderColumn(): string
    {
        return 'id';
    }
}

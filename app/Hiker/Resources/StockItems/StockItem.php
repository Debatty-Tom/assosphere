<?php

namespace App\Hiker\Resources\StockItems;

use App\Support\HasOrganization;
use Hiker\Components\Icon\Icon;
use Hiker\Resource;
use Illuminate\Database\Eloquent\Builder;

class StockItem extends Resource
{
    use HasOrganization;

    /**
     * Get the resource singular display label
     */
    public static function singularLabel(): string
    {
        return __('resources.stock_items.singular');
    }

    /**
     * Get the resource plural display label
     */
    public static function pluralLabel(): string
    {
        return __('resources.stock_items.plural');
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
            Attributes\Name::class,
            Attributes\Category::class,
            Attributes\ItemCount::class,
        ];
    }

    /**
     * Get the columns to be displayed by default
     */
    public static function getDefaultColumns(): array
    {
        return ['name', 'category', 'item_count'];
    }

    /**
     * Get the default order by config
     */
    public static function getDefaultOrderColumn(): string
    {
        return 'name';
    }

    public static function getDefaultOrderDirection(): string
    {
        return 'asc';
    }

    public static function indexQuery($query): Builder
    {
        return $query->where('stock_items.organization_id', auth()->user()?->currentOrganization?->id);
    }
}

<?php

namespace App\Hiker\Resources\StockLots;

use Hiker\Components\Fields\Select\Item;
use Hiker\Components\Icon\Icon;
use Hiker\Resource;
use Illuminate\Database\Eloquent\Builder;

class StockLot extends Resource
{
    /**
     * Get the resource singular display label
     */
    public static function singularLabel(): string
    {
        return __('resources.stock_lots.singular');
    }

    /**
     * Get the resource plural display label
     */
    public static function pluralLabel(): string
    {
        return __('resources.stock_lots.plural');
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
            Attributes\Quantity::class,
            Attributes\ExpirationDate::class,
            Attributes\LotLocation::class,
            Attributes\Alerts::class,
            Attributes\Status::class,
            Attributes\Price::class,
        ];
    }

    /**
     * Get the columns to be displayed by default
     */
    public static function getDefaultColumns(): array
    {
        return ['quantity', 'status', 'availability', 'item_name', 'price', 'location', 'expiration_date', 'alerts'];
    }

    /**
     * Get the default order by config
     */
    public static function getDefaultOrderColumn(): string
    {
        return 'expiration_date';
    }

    public static function searchQuery(Builder $query, $terms): Builder
    {
        return $query
            ->select('stock_lots.*')
            ->join('stock_items', 'stock_items.id', '=', 'stock_lots.stock_item_id')
            ->join('stock_categories', 'stock_categories.id', '=', 'stock_items.stock_category_id')
            ->where('stock_items.organization_id', auth()->user()->currentOrganization->id)
            ->where(function ($q) use ($terms) {
                $q->where('stock_lots.status', 'LIKE', '%' . $terms . '%')
                    ->orWhere('stock_lots.quantity', 'LIKE', '%' . $terms . '%')
                    ->orWhere('stock_lots.availability', 'LIKE', '%' . $terms . '%')
                    ->orWhere('stock_items.name', 'LIKE', '%' . $terms . '%')
                    ->orWhere('stock_categories.name', 'LIKE', '%' . $terms . '%');
            });
    }

    public function searchResultComponent(string $search): \Hiker\Views\Component
    {
        return Item::make()
            ->label(self::singularLabel())
            ->secondary("{$this->quantity} - {$this->stockItem->name}")
            ->icon(static::icon())
            ->read($this);
    }
}

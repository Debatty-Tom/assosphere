<?php

namespace App\Hiker\Resources\StockLocations;

use Hiker\Components\Fields\Select\Item;
use Hiker\Components\Icon\Icon;
use Hiker\Components\Text\Text;
use Hiker\Resource;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;

class StockLocation extends Resource
{
    /**
     * Get the resource singular display label
     */
    public static function singularLabel(): string
    {
        return __('resources.stock_locations.singular');
    }

    /**
     * Get the resource plural display label
     */
    public static function pluralLabel(): string
    {
        return __('resources.stock_locations.plural');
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
            Attributes\Address::class,
        ];
    }

    /**
     * Get the columns to be displayed by default
     */
    public static function getDefaultColumns(): array
    {
        return ['name', 'address'];
    }

    /**
     * Get the default order by config
     */
    public static function getDefaultOrderColumn(): string
    {
        return 'name';
    }

    public static function indexQuery($query): Builder
    {
        return $query->where('stock_locations.organization_id', auth()->user()?->currentOrganization?->id);
    }

    public static function searchQuery(Builder $query, $terms): Builder
    {
        return $query
            ->where('stock_locations.organization_id', auth()->user()->currentOrganization->id)
            ->where(function ($q) use ($terms) {
                $q->where('name', 'LIKE', '%' . $terms . '%')
                    ->orWhere('address', 'LIKE', '%' . $terms . '%');
            });
    }

    public function searchResultComponent(string $search): Component
    {
        return Item::make()
            ->label(self::singularLabel())
            ->secondary($this->name)
            ->icon(static::icon())
            ->read($this);
    }
}

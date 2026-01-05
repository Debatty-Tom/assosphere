<?php

namespace App\Hiker\Resources\StockLots\Attributes;

use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;

class LotLocation extends Attribute
{
    public $key = 'location';

    public function title(): string
    {
        return __('attributes.stock_lots.location');
    }

    public function component($resource): Component
    {
        return Text::make($resource->stockLocation->name ?? null);
    }

    public function orderQuery(Builder $query, string $direction): Builder
    {
        return $query
            ->join('stock_locations', 'stock_locations.id', '=', 'stock_lots.stock_location_id')
            ->orderBy('stock_locations.name', $direction);
    }
}

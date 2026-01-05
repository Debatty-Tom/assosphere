<?php

namespace App\Hiker\Resources\StockLocations\Attributes;

use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;

class Address extends Attribute
{
    public $key = 'address';

    public function title(): string
    {
        return __('attributes.stock_locations.address');
    }

    public function component($resource): Component
    {
        return Text::make($resource->address ?? null);
    }

    public function orderQuery(Builder $query, string $direction): Builder
    {
        return $query->orderBy('address', $direction);
    }
}

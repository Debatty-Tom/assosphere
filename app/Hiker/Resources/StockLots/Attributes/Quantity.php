<?php

namespace App\Hiker\Resources\StockLots\Attributes;

use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;

class Quantity extends Attribute
{
    public $key = 'quantity';

    public function title(): string
    {
        return __('attributes.stock_lots.quantity');
    }

    public function component($resource): Component
    {
        return Text::make($resource->quantity ?? null);
    }

    public function orderQuery(Builder $query, string $direction): Builder
    {
        return $query->orderBy('quantity', $direction);
    }
}

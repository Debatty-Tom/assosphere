<?php

namespace App\Hiker\Resources\StockLots\Attributes;

use Brick\Money\Money;
use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Contracts\Database\Eloquent\Builder;

class Price extends Attribute
{
    public $key = 'price';

    public function title(): string
    {
        return __('attributes.stock_lots.price');
    }

    public function component($resource): Component
    {
        return Text::make($resource->price_amount ? Money::ofMinor($resource->price_amount, $resource->price_currency)->formatTo('fr_FR') : null);
    }

    public function orderQuery(Builder $query, string $direction): Builder
    {
        return $query->orderBy('price_amount', $direction);
    }
}

<?php

namespace App\Hiker\Resources\StockLots\Attributes;

use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;

class ExpirationDate extends Attribute
{
    public $key = 'expiration_date';

    public function title(): string
    {
        return __('attributes.stock_lots.expiration_date');
    }

    public function component($resource): Component
    {
        return Text::make(optional($resource->expiration_date)->format('d-m-Y'));
    }

    public function orderQuery(Builder|Relation $query, string $direction): Builder|Relation
    {
        return $query->orderBy('expiration_date', $direction);
    }
}

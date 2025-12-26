<?php

namespace App\Hiker\Resources\StockItems\Attributes;

use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;

class Name extends Attribute
{
    public $key = 'name';

    public function title(): string
    {
        return 'Name';
    }

    public function component($resource): Component
    {
        return Text::make($resource->name ?? null);
    }

    public function orderQuery(Builder|Relation $query, string $direction): Builder|Relation
    {
        return $query->orderBy('stock_items.name', $direction);
    }
}

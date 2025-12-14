<?php

namespace App\Hiker\Resources\StockCategories\Attributes;

use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;

class Items extends Attribute
{
    public $key = 'items';

    public function title(): string
    {
        return 'Items';
    }

    public function eagerLoad(Builder $query): void
    {
        $query->withCount('stockItems');
    }

    public function component($resource): Component
    {
        return Text::make($resource->stock_items_count)->icon('box');
    }

    public function orderQuery(Builder $query, string $direction): Builder
    {
        return $query->orderBy('items', $direction);
    }
}

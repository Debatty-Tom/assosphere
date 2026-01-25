<?php

namespace App\Hiker\Resources\StockLots\Attributes;

use Hiker\Components\Badge\Badge;
use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;

class ItemName extends Attribute
{
    public $key = 'item_name';

    public function title(): string
    {
        return __('attributes.stock_lots.item_name');
    }

    public function component($resource): Component
    {
        return Text::make($resource->stockItem->name ?? null);
    }

    public function orderQuery(Builder $query, string $direction): Builder
    {
        return $query
            ->join('stock_items', 'stock_items.id', '=', 'stock_item_id')
            ->orderBy('stock_items.name', $direction);
    }
}

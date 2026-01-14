<?php

namespace App\Hiker\Resources\StockItems\Attributes;

use App\Support\LotAvailability;
use App\Support\LotStatus;
use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;

class ItemCount extends Attribute
{
    public $key = 'item_count';

    public bool $orderable = false;

    public function title(): string
    {
        return __('attributes.stock_items.item_count');
    }

    public function component($resource): Component
    {
        $count = $resource->stockLots
            ->where('status', '=', LotStatus::InStock)
            ->where('availability', '!=', LotAvailability::Sold)
            ->sum('quantity');

        return Text::make($count);
    }
}

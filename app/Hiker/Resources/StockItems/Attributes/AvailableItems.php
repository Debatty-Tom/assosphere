<?php

namespace App\Hiker\Resources\StockItems\Attributes;

use App\Support\LotAvailability;
use App\Support\LotStatus;
use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;

class AvailableItems extends Attribute
{
    public $key = 'available_items';

    public bool $orderable = false;

    public function title(): string
    {
        return __('attributes.stock_items.available_items');
    }

    public function component($resource): Component
    {
        $count = $resource->stockLots
            ->where('status', '=', LotStatus::InStock)
            ->where('availability', '=', LotAvailability::Available)
            ->sum('quantity');

        return Text::make($count);
    }
}

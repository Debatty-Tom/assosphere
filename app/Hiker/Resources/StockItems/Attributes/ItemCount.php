<?php

namespace App\Hiker\Resources\StockItems\Attributes;

use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;

class ItemCount extends Attribute
{
    public $key = 'item_count';

    public bool $orderable = false;

    public function title(): string
    {
        return 'ItemCount';
    }

    public function component($resource): Component
    {
        $count = 0;

        foreach ($resource->stockLots as $stockLot) {
            $count += $stockLot->quantity;
        }

        return Text::make($count);
    }
}

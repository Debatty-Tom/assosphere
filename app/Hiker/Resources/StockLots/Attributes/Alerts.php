<?php

namespace App\Hiker\Resources\StockLots\Attributes;

use Hiker\Components\Icon\Icon;
use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;

class Alerts extends Attribute
{
    public $key = 'alerts';

    public bool $orderable = false;

    public function title(): string
    {
        return __('attributes.stock_lots.alerts');
    }

    public function component($resource): Component
    {
        if (count($resource->stockAlerts) > 0) {
            return Icon::make('warning');
        }
        return Text::make(null);
    }
}

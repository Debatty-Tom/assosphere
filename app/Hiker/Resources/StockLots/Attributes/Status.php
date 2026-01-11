<?php

namespace App\Hiker\Resources\StockLots\Attributes;

use Hiker\Components\Badge\Badge;
use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;

class Status extends Attribute
{
    public $key = 'status';

    public function title(): string
    {
        return __('attributes.stock_lots.status');
    }

    public function component($resource): Component
    {
        return Badge::make()
            ->label($resource->status->getTranslatedStatus())
            ->modifiers([$resource->status->getColor(), 'pill']);
    }

    public function orderQuery(Builder $query, string $direction): Builder
    {
        return $query->orderBy('status', $direction);
    }
}

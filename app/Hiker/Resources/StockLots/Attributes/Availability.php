<?php

namespace App\Hiker\Resources\StockLots\Attributes;

use App\Support\LotAvailability;
use Hiker\Components\Badge\Badge;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;

class Availability extends Attribute
{
    public $key = 'availability';

    public function title(): string
    {
        return __('attributes.stock_lots.availability');
    }

    public function component($resource): Component
    {
        return Badge::make()
            ->label($resource->availability->getTranslatedAvailability())
            ->modifiers([$resource->availability->getColor(), 'pill']);
    }

    public function orderQuery(Builder $query, string $direction): Builder
    {
        return $query->orderBy('availability', $direction);
    }
}

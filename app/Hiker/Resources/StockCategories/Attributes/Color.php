<?php

namespace App\Hiker\Resources\StockCategories\Attributes;

use Hiker\Components\Badge\Badge;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;

class Color extends Attribute
{
    public $key = 'color';

    public function title(): string
    {
        return __('attributes.stock_categories.color');
    }

    public function component($resource): Component
    {

        return Badge::make()
            ->label($resource->color->getTranslatedColor())
            ->modifiers([$resource->color->value, 'pill']);
    }

    public function orderQuery(Builder $query, string $direction): Builder
    {
        return $query->orderBy('color', $direction);
    }
}

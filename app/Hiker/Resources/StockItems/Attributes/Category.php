<?php

namespace App\Hiker\Resources\StockItems\Attributes;

use Hiker\Components\Badge\Badge;
use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;

class Category extends Attribute
{
    public $key = 'category';

    public function title(): string
    {
        return 'Category';
    }

    public function component($resource): Component
    {
        return Badge::make()
            ->label($resource->stockCategory->name ?? null)
            ->modifiers([$resource->stockCategory->color, 'pill']);
    }

    public function orderQuery(Builder $query, string $direction): Builder
    {
        return $query->orderBy('category', $direction);
    }
}

<?php

namespace App\Hiker\Resources\StockItems\Attributes;

use App\Support\HasOrganization;
use Hiker\Components\Badge\Badge;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;

class Category extends Attribute
{
    use HasOrganization;

    public $key = 'category';

    public function title(): string
    {
        return __('attributes.stock_items.category');
    }

    public function component($resource): Component
    {
        return Badge::make()
            ->label($resource->stockCategory->name ?? null)
            ->modifiers([$resource->stockCategory->color->value, 'pill']);
    }

    public function orderQuery(Builder $query, string $direction): Builder
    {
        return $query
            ->select('stock_items.*')
            ->join('stock_categories', 'stock_categories.id', '=', 'stock_items.stock_category_id')
            ->orderBy('stock_categories.name', $direction);
    }
}

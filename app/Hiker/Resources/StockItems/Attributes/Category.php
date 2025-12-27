<?php

namespace App\Hiker\Resources\StockItems\Attributes;

use App\HasOrganization;
use Hiker\Components\Badge\Badge;
use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;

class Category extends Attribute
{
    use HasOrganization;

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
        return $query
            ->where('organization_id', '=', $this->getCurrentOrganization()->id)
            ->join('stock_categories', 'stock_categories.id', '=', 'stock_items.category_id')
            ->orderBy('stock_categories.name', $direction);
    }
}

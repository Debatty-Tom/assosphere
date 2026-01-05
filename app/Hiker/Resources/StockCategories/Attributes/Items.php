<?php

namespace App\Hiker\Resources\StockCategories\Attributes;

use App\Support\HasOrganization;
use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;

class Items extends Attribute
{
    use HasOrganization;

    public $key = 'items';

    public bool $orderable = false;

    public function title(): string
    {
        return __('attributes.stock_categories.items');
    }

    public function eagerLoad(Builder $query): void
    {
        $query->withCount([
            'stockItems' => fn ($q) => $q->forOrganization($this->getCurrentOrganization()->id),
        ]);
    }

    public function component($resource): Component
    {
        return Text::make($resource->stock_items_count)->icon('box');
    }
}

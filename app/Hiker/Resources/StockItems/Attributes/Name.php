<?php

namespace App\Hiker\Resources\StockItems\Attributes;

use App\Support\HasOrganization;
use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;

class Name extends Attribute
{
    use HasOrganization;

    public $key = 'name';

    public function title(): string
    {
        return __('attributes.stock_items.name');
    }

    public function component($resource): Component
    {
        return Text::make($resource->name ?? null);
    }

    public function orderQuery(Builder $query, string $direction): Builder
    {
        return $query->orderBy('stock_items.name', $direction);
    }
}

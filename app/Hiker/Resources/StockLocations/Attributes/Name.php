<?php

namespace App\Hiker\Resources\StockLocations\Attributes;

use App\Support\HasOrganization;
use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;

class Name extends Attribute
{
    use HasOrganization;

    public $key = 'name';

    public function title(): string
    {
        return __('attributes.stock_locations.name');
    }

    public function component($resource): Component
    {
        return Text::make($resource->name ?? null);
    }

    public function orderQuery(Builder|Relation $query, string $direction): Builder|Relation
    {
        return $query
            ->where('organization_id', '=', $this->getCurrentOrganization()->id)
            ->orderBy('stock_locations.name', $direction);
    }
}

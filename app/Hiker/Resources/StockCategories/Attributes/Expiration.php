<?php

namespace App\Hiker\Resources\StockCategories\Attributes;

use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;

class Expiration extends Attribute
{
    public $key = 'expiration';

    public function title(): string
    {
        return 'Expiration';
    }

    public function component($resource): Component
    {
        return Text::make($resource->expiration ?? null);
    }

    public function orderQuery(Builder $query, string $direction): Builder 
    {
        return $query->orderBy('expiration', $direction);
    }
}

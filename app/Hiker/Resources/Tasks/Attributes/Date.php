<?php

namespace App\Hiker\Resources\Tasks\Attributes;

use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;

class Date extends Attribute
{
    public $key = 'date';

    public function title(): string
    {
        return 'Date';
    }

    public function component($resource): Component
    {
        return Text::make($resource->date ?? null);
    }

    public function orderQuery(Builder $query, string $direction): Builder
    {
        return $query->orderBy('date', $direction);
    }
}

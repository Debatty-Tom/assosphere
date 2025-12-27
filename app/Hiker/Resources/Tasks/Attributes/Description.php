<?php

namespace App\Hiker\Resources\Tasks\Attributes;

use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;

class Description extends Attribute
{
    public $key = 'description';

    public function title(): string
    {
        return 'Description';
    }

    public function component($resource): Component
    {
        return Text::make($resource->description ?? null);
    }

    public function orderQuery(Builder $query, string $direction): Builder
    {
        return $query->orderBy('description', $direction);
    }
}

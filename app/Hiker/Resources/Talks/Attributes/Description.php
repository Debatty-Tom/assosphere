<?php

namespace App\Hiker\Resources\Talks\Attributes;

use Hiker\Components\Text\Text;
use Illuminate\Database\Eloquent\Builder;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;

class Description extends Attribute
{
    public $key = 'description';

    public function title(): string
    {
        return 'Description';
    }

    public function component($resource): Component
    {
        return Text::make($resource->description);
    }

    public function orderQuery(Builder $query, string $direction): Builder
    {
        return $query->orderBy('description', $direction);
    }
}

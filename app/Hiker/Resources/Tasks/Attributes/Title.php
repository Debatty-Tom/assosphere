<?php

namespace App\Hiker\Resources\Tasks\Attributes;

use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;

class Title extends Attribute
{
    public $key = 'title';

    public function title(): string
    {
        return 'Title';
    }

    public function component($resource): Component
    {
        return Text::make($resource->title ?? null);
    }

    public function orderQuery(Builder $query, string $direction): Builder
    {
        return $query->orderBy('title', $direction);
    }
}

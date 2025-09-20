<?php

namespace App\Hiker\Resources\Speakers\Attributes;

use Hiker\Components\Text\Text;
use Illuminate\Database\Eloquent\Builder;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;

class Url extends Attribute
{
    public $key = 'url';

    public function title(): string
    {
        return 'Url';
    }

    public function component($resource): Component
    {
        return Text::make($resource->url);
    }

    public function orderQuery(Builder $query, string $direction): Builder
    {
        return $query->orderBy('url', $direction);
    }
}

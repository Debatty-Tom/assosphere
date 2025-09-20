<?php

namespace App\Hiker\Resources\Speakers\Attributes;

use Hiker\Components\Text\Text;
use Illuminate\Database\Eloquent\Builder;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;

class Bio extends Attribute
{
    public $key = 'bio';

    public function title(): string
    {
        return 'Bio';
    }

    public function component($resource): Component
    {
        return Text::make($resource->bio);
    }

    public function orderQuery(Builder $query, string $direction): Builder
    {
        return $query->orderBy('bio', $direction);
    }
}

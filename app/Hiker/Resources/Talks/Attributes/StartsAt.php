<?php

namespace App\Hiker\Resources\Talks\Attributes;

use Hiker\Components\Text\Text;
use Illuminate\Database\Eloquent\Builder;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;

class StartsAt extends Attribute
{
    public $key = 'starts_at';

    public function title(): string
    {
        return 'Starts';
    }

    public function component($resource): Component
    {
        return Text::make($resource->starts_at->format('M j Y, h:i A'));
    }

    public function orderQuery(Builder $query, string $direction): Builder
    {
        return $query->orderBy('starts_at', $direction);
    }
}

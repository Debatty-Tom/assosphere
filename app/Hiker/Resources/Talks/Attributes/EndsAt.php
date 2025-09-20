<?php

namespace App\Hiker\Resources\Talks\Attributes;

use Hiker\Components\Text\Text;
use Illuminate\Database\Eloquent\Builder;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;

class EndsAt extends Attribute
{
    public $key = 'ends_at';

    public function title(): string
    {
        return 'Ends';
    }

    public function component($resource): Component
    {
        return Text::make($resource->ends_at->format('M j Y, h:i A'));
    }

    public function orderQuery(Builder $query, string $direction): Builder
    {
        return $query->orderBy('ends_at', $direction);
    }
}

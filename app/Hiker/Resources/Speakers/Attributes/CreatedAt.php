<?php

namespace App\Hiker\Resources\Speakers\Attributes;

use Hiker\Components\Text\Text;
use Illuminate\Database\Eloquent\Builder;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;

class CreatedAt extends Attribute
{
    public $key = 'created_at';

    public function title(): string
    {
        return 'Created';
    }

    public function component($resource): Component
    {
        return Text::make($resource->created_at->format('M j Y, h:i A'));
    }

    public function orderQuery(Builder $query, string $direction): Builder
    {
        return $query->orderBy('created_at', $direction);
    }
}

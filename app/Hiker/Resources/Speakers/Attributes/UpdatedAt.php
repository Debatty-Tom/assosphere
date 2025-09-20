<?php

namespace App\Hiker\Resources\Speakers\Attributes;

use Hiker\Components\Text\Text;
use Illuminate\Database\Eloquent\Builder;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;

class UpdatedAt extends Attribute
{
    public $key = 'updated_at';

    public function title(): string
    {
        return 'Updated';
    }

    public function component($resource): Component
    {
        return Text::make($resource->updated_at->format('M j Y, h:i A'));
    }

    public function orderQuery(Builder $query, string $direction): Builder
    {
        return $query->orderBy('updated_at', $direction);
    }
}

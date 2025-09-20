<?php

namespace App\Hiker\Resources\Speakers\Attributes;

use Hiker\Components\Text\Text;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;

class Name extends Attribute
{
    public $key = 'name';

    public function title(): string
    {
        return 'Name';
    }

    public function component($resource): Component
    {
        return Text::make($resource->name)
            ->image(Storage::url($resource->picture));
    }

    public function orderQuery(Builder $query, string $direction): Builder
    {
        return $query->orderBy('name', $direction);
    }
}

<?php

namespace App\Hiker\Resources\Notes\Attributes;

use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;

class Title extends Attribute
{
    public $key = 'title';

    public function title(): string
    {
        return __('attributes.notes.title');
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

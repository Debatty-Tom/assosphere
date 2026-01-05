<?php

namespace App\Hiker\Resources\FileCategories\Attributes;

use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;

class Color extends Attribute
{
    public $key = 'color';

    public function title(): string
    {
        return __('attributes.file_category.color');
    }

    public function component($resource): Component
    {
        return Text::make($resource->color ?? null);
    }

    public function orderQuery(Builder $query, string $direction): Builder
    {
        return $query->orderBy('color', $direction);
    }
}

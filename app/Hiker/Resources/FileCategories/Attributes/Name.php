<?php

namespace App\Hiker\Resources\FileCategories\Attributes;

use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;

class Name extends Attribute
{
    public $key = 'name';

    public function title(): string
    {
        return __('attributes.file_category.name');
    }

    public function component($resource): Component
    {
        return Text::make($resource->name ?? null);
    }

    public function orderQuery(Builder $query, string $direction): Builder
    {
        return $query->orderBy('name', $direction);
    }
}

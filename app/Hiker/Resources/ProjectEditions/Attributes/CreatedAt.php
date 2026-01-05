<?php

namespace App\Hiker\Resources\ProjectEditions\Attributes;

use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;

class CreatedAt extends Attribute
{
    public $key = 'created_at';

    public function title(): string
    {
        return __('attributes.project_editions.created_at');
    }

    public function component($resource): Component
    {
        return Text::make($resource->createdat ?? null);
    }

    public function orderQuery(Builder $query, string $direction): Builder
    {
        return $query->orderBy('created_at', $direction);
    }
}

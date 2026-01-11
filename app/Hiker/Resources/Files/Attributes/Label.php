<?php

namespace App\Hiker\Resources\Files\Attributes;

use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;

class Label extends Attribute
{
    public $key = 'label';

    public function title(): string
    {
        return __('attributes.files.label');
    }

    public function component($resource): Component
    {
        return Text::make($resource->label ?? null);
    }

    public function orderQuery(Builder|Relation $query, string $direction): Builder|Relation
    {
        return $query->orderBy('label', $direction);
    }
}

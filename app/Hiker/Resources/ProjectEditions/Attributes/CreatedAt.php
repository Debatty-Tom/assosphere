<?php

namespace App\Hiker\Resources\projectEditions\Attributes;

use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;

class CreatedAt extends Attribute
{
    public $key = 'createdat';

    public function title(): string
    {
        return 'CreatedAt';
    }

    public function component($resource): Component
    {
        return Text::make($resource->createdat ?? null);
    }

    public function orderQuery(Builder $query, string $direction): Builder 
    {
        return $query->orderBy('createdat', $direction);
    }
}

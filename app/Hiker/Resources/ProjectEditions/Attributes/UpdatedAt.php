<?php

namespace App\Hiker\Resources\projectEditions\Attributes;

use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;

class UpdatedAt extends Attribute
{
    public $key = 'updatedat';

    public function title(): string
    {
        return 'UpdatedAt';
    }

    public function component($resource): Component
    {
        return Text::make($resource->updatedat ?? null);
    }

    public function orderQuery(Builder $query, string $direction): Builder 
    {
        return $query->orderBy('updatedat', $direction);
    }
}

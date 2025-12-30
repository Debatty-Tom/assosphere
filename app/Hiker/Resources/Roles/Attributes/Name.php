<?php

namespace App\Hiker\Resources\Roles\Attributes;

use App\HasOrganization;
use Hiker\Components\Text\Text;
use Illuminate\Database\Eloquent\Builder;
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
        return Text::make($resource->name ?? null);
    }

    public function orderQuery(Builder $query, string $direction): Builder
    {
        return $query->orderBy('name', $direction);
    }
}

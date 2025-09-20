<?php

namespace App\Hiker\Resources\Users\Attributes;

use Hiker\Components\Text\Text;
use Illuminate\Database\Eloquent\Builder;
use Hiker\Structures\Archive\Attribute;
use Illuminate\Support\Facades\Storage;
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
            ->image(Storage::url('users/user-1.webp'));
    }

    public function orderQuery(Builder $query, string $direction): Builder
    {
        return $query->orderBy('name', $direction);
    }
}

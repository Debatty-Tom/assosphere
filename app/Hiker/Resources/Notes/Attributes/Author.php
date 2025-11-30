<?php

namespace App\Hiker\Resources\Notes\Attributes;

use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;

class Author extends Attribute
{
    public $key = 'author';

    public function title(): string
    {
        return 'Author';
    }

    public function component($resource): Component
    {
        return Text::make($resource->author ?? null);
    }

    public function orderQuery(Builder $query, string $direction): Builder 
    {
        return $query->orderBy('author', $direction);
    }
}

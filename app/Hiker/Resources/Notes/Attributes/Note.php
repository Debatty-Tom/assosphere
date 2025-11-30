<?php

namespace App\Hiker\Resources\Notes\Attributes;

use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;

class Note extends Attribute
{
    public $key = 'note';

    public function title(): string
    {
        return 'Note';
    }

    public function component($resource): Component
    {
        return Text::make($resource->note ?? null);
    }

    public function orderQuery(Builder $query, string $direction): Builder 
    {
        return $query->orderBy('note', $direction);
    }
}

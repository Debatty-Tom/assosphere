<?php

namespace App\Hiker\Resources\Notes\Attributes;

use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class Note extends Attribute
{
    public $key = 'note';

    public function title(): string
    {
        return __('attributes.notes.note');
    }

    public function component($resource): Component
    {
        return Text::make(str_replace(["\r", "\n"], ' ', Str::limit(str($resource->note ?? null)->typography(), 30, '...')));
    }

    public function orderQuery(Builder $query, string $direction): Builder
    {
        return $query->orderBy('note', $direction);
    }
}

<?php

namespace App\Hiker\Resources\Talks\Attributes;

use Hiker\Components\Text\Text;
use Illuminate\Database\Eloquent\Builder;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Support\Facades\Storage;

class Speaker extends Attribute
{
    public $key = 'speaker';

    public function title(): string
    {
        return 'Speaker';
    }

    public function component($resource): Component
    {
        return Text::make($resource->speaker->name)
            ->image(Storage::url($resource->speaker->picture));
    }

    public function eagerLoad(Builder $query): void
    {
        $query->with('speaker');
    }

    public function orderQuery(Builder $query, string $direction): Builder
    {
        return $query->select('talks.*')
            ->join('speakers', 'speakers.id', '=', 'talks.speaker_id')
            ->orderBy('speakers.name', $direction);
    }
}

<?php

namespace App\Hiker\Resources\ProjectEditions\Attributes;

use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Date extends Attribute
{
    public $key = 'date';

    public function title(): string
    {
        return 'Date';
    }

    public function component($resource): Component
    {
        return Text::make($resource->date ?? null);
    }

    public function orderQuery($query, string $direction): Builder
    {
        if ($query instanceof HasMany) {
            $query = $query->getQuery();
        }

        return $query->orderBy('date', $direction);
    }
}

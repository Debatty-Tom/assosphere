<?php

namespace App\Hiker\Resources\ProjectEditions\Attributes;

use App\Support\HasHumanDate;
use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Date extends Attribute
{
    use HasHumanDate;
    public $key = 'date';

    public function title(): string
    {
        return __('attributes.project_editions.date');
    }

    public function component($resource): Component
    {
        return Text::make($this->getDateHumanAttribute($resource));
    }

    public function orderQuery($query, string $direction): Builder
    {
        if ($query instanceof HasMany) {
            $query = $query->getQuery();
        }

        return $query->orderBy('start_date', $direction);
    }
}

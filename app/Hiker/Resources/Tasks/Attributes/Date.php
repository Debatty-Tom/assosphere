<?php

namespace App\Hiker\Resources\Tasks\Attributes;

use App\Support\HasHumanDate;
use App\Support\HasOrganization;
use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;

class Date extends Attribute
{
    use HasOrganization, HasHumanDate;

    public $key = 'date';

    public function title(): string
    {
        return __('attributes.tasks.date');
    }

    public function component($resource): Component
    {
        return Text::make($this->getDateHumanAttribute($resource));
    }

    public function orderQuery(Builder $query, string $direction): Builder
    {
        return $query->orderBy('date', $direction);
    }
}

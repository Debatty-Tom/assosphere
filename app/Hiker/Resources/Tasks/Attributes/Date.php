<?php

namespace App\Hiker\Resources\Tasks\Attributes;

use App\HasOrganization;
use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;

class Date extends Attribute
{
    use HasOrganization;

    public $key = 'date';

    public function title(): string
    {
        return 'Date';
    }

    public function component($resource): Component
    {
        return Text::make($resource->date ?? null);
    }

    public function orderQuery(Builder $query, string $direction): Builder
    {
        return $query
            ->where('organization_id', '=', $this->getCurrentOrganization()->id)
            ->orderBy('date', $direction);
    }
}

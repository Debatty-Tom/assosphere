<?php

namespace App\Hiker\Resources\Tasks\Attributes;

use App\HasOrganization;
use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;

class Description extends Attribute
{
    use HasOrganization;

    public $key = 'description';

    public function title(): string
    {
        return 'Description';
    }

    public function component($resource): Component
    {
        return Text::make($resource->description ?? null);
    }

    public function orderQuery(Builder $query, string $direction): Builder
    {
        return $query
            ->where('organization_id', '=', $this->getCurrentOrganization()->id)
            ->orderBy('description', $direction);
    }
}

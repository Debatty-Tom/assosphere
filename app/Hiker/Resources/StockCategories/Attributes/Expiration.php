<?php

namespace App\Hiker\Resources\StockCategories\Attributes;

use App\HasOrganization;
use Hiker\Components\Icon\Icon;
use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;

class Expiration extends Attribute
{
    use HasOrganization;

    public $key = 'expiration_date';

    public function title(): string
    {
        return 'Expiration';
    }

    public function component($resource): Component
    {
        return $resource->expiration_date
            ? Icon::make('checkmark')
            : Icon::make('close');
    }

    public function orderQuery(Builder $query, string $direction): Builder
    {
        return $query
            ->where('organization_id', '=', $this->getCurrentOrganization()->id)
            ->orderBy('expiration_date', $direction);
    }
}

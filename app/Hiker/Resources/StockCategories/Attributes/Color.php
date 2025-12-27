<?php

namespace App\Hiker\Resources\StockCategories\Attributes;

use App\HasOrganization;
use Hiker\Components\Badge\Badge;
use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;

class Color extends Attribute
{
    use HasOrganization;

    public $key = 'color';

    public function title(): string
    {
        return 'Color';
    }

    public function component($resource): Component
    {
        return Badge::make()
            ->label($resource->color)
            ->modifiers([$resource->color, 'pill']);
    }

    public function orderQuery(Builder $query, string $direction): Builder
    {
        return $query
            ->where('organization_id', '=', $this->getCurrentOrganization()->id)
            ->orderBy('color', $direction);
    }
}

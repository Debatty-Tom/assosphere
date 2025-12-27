<?php

namespace App\Hiker\Resources\StockCategories\Attributes;

use App\HasOrganization;
use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;

class Items extends Attribute
{
    use HasOrganization;

    public $key = 'items';

    public function title(): string
    {
        return 'Items';
    }

    public function eagerLoad(Builder $query): void
    {
        $query->withCount([
            'stockItems' => fn ($q) => $q->forOrganization($this->getCurrentOrganization()->id),
        ]);
    }

    public function component($resource): Component
    {
        return Text::make($resource->stock_items_count)->icon('box');
    }

    public function orderQuery(Builder $query, string $direction): Builder
    {
        return $query
            ->join('users', 'users.category_id', '=', 'categories.id')
            ->where('organization_id', '=', $this->getCurrentOrganization()->id)
            ->groupBy('categories.id')
            ->orderBy('users.name', $direction);
    }
}

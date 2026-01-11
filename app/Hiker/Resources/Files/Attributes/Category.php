<?php

namespace App\Hiker\Resources\Files\Attributes;

use Hiker\Components\Badge\Badge;
use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;

class Category extends Attribute
{
    public $key = 'category';

    public function title(): string
    {
        return __('attributes.files.category');
    }

    public function component($resource): Component
    {
        return Badge::make()
            ->label($resource->fileCategory->name ?? null)
            ->modifiers([$resource->fileCategory->color, 'pill']);
    }

    public function orderQuery(Builder $query, string $direction): Builder
    {
        return $query
            ->join('file_categories', 'file_categories.id', '=', 'file_category_id')
            ->orderBy('file_categories.name', $direction);
    }
}

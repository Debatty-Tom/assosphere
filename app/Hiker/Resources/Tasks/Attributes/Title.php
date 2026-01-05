<?php

namespace App\Hiker\Resources\Tasks\Attributes;

use App\Support\HasOrganization;
use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;

class Title extends Attribute
{
    use HasOrganization;

    public $key = 'title';

    public function title(): string
    {
        return __('attributes.tasks.title');
    }

    public function component($resource): Component
    {
        return Text::make($resource->title ?? null);
    }

    public function orderQuery(Builder $query, string $direction): Builder
    {
        return $query->orderBy('title', $direction);
    }
}

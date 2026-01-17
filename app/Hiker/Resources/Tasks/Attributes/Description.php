<?php

namespace App\Hiker\Resources\Tasks\Attributes;

use App\Support\HasOrganization;
use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class Description extends Attribute
{
    use HasOrganization;

    public $key = 'description';

    public function title(): string
    {
        return __('attributes.tasks.description');
    }

    public function component($resource): Component
    {
        return Text::make(str_replace(["\r", "\n"], ' ',Str::limit(str($resource->description ?? null)->typography(), 30, '...')));
    }

    public function orderQuery(Builder $query, string $direction): Builder
    {
        return $query->orderBy('description', $direction);
    }
}

<?php

namespace App\Hiker\Resources\Tasks\Attributes;

use App\TaskSatus;
use Hiker\Components\Badge\Badge;
use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;

class Status extends Attribute
{
    public $key = 'status';

    public function title(): string
    {
        return 'Status';
    }

    public function component($resource): Component
    {
        return Badge::make()
            ->label($resource->status)
            ->modifiers([$resource->status === TaskSatus::Completed->value ? 'green' : 'red', 'pill']);
    }

    public function orderQuery(Builder $query, string $direction): Builder
    {
        return $query->orderBy('status', $direction);
    }
}

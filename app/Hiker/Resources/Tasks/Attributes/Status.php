<?php

namespace App\Hiker\Resources\Tasks\Attributes;

use App\Support\TaskStatus;
use Hiker\Components\Badge\Badge;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;

class Status extends Attribute
{
    public $key = 'status';

    public function title(): string
    {
        return __('attributes.tasks.status');
    }

    public function component($resource): Component
    {
        $status = TaskStatus::from($resource->status);

        return Badge::make()
            ->label($status->getTranslatedStatus())
            ->modifiers([$status->getStatusColor(), 'pill']);
    }

    public function orderQuery(Builder $query, string $direction): Builder
    {
        return $query->orderBy('status', $direction);
    }
}

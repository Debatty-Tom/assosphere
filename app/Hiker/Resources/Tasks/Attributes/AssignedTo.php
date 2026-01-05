<?php

namespace App\Hiker\Resources\Tasks\Attributes;

use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;

class AssignedTo extends Attribute
{
    public $key = 'assigned_to';

    public function title(): string
    {
        return __('attributes.tasks.assigned_to');
    }

    public function component($resource): Component
    {
        $names = $resource->assignments->map(function ($assignment) {
            return $assignment->user->name ?? null;
        })->filter()->unique()->implode(', ');

        return Text::make($names);
    }

    public function eagerLoad(Builder|Relation $query): void
    {
        $query->with('assignments');
    }

    public function orderQuery(Builder $query, string $direction): Builder
    {
        return $query->select('tasks.*')
            ->join('assignments', 'assignments.task_id', '=', 'tasks.id')
            ->join('users', 'users.id', '=', 'assignments.user_id')
            ->groupBy('tasks.id')
            ->orderByRaw('MIN(users.name) ' . $direction);
    }
}

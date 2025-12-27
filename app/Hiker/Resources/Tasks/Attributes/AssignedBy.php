<?php

namespace App\Hiker\Resources\Tasks\Attributes;

use App\HasOrganization;
use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;

class AssignedBy extends Attribute
{
    use HasOrganization;

    public $key = 'assigned_by';

    public function title(): string
    {
        return 'AssignedBy';
    }

    public function component($resource): Component
    {
        $names = $resource->assignments->map(function ($assignment) {
            return $assignment->assignedBy->name ?? null;
        })->filter()->unique()->implode(', ');

        return Text::make($names);
    }


    public function eagerLoad(Builder|Relation $query): void
    {
        $query->with('assignments');
    }

    public function orderQuery(Builder|Relation $query, string $direction): Builder|Relation
    {
        return $query->select('tasks.*')
            ->join('assignments', 'assignments.task_id', '=', 'tasks.id')
            ->join('users', 'users.id', '=', 'assignments.assigned_by')
            ->where('organization_id', '=', $this->getCurrentOrganization()->id)
            ->groupBy('tasks.id')
            ->orderByRaw('MIN(users.name) ' . $direction);
    }
}

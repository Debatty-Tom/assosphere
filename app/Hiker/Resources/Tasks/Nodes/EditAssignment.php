<?php

namespace App\Hiker\Resources\Tasks\Nodes;

use App\Models\Assignment;
use App\Support\HasOrganization;
use App\Support\TaskStatus;
use Hiker\Tracks\Baggage;
use Hiker\Tracks\Node;
use Hiker\Tracks\Nodes\Saveable;
use Hiker\Tracks\Trips\Trip;
use Illuminate\Support\Facades\Auth;

class EditAssignment extends Node implements Saveable
{
    use HasOrganization;

    protected $model;

    /**
     * Run the saveable node
     *
     * @param \Hiker\Tracks\Trips\Trip $trip
     * @return void
     */
    public function execute(Trip $trip): void
    {
        $bag = $trip->baggage();
        $assignedTo = collect(json_decode($bag->assigned_to, true) ?? [])
            ->map(fn ($id) => (int) $id)
            ->unique();

        $task = $trip->resource();

        $existingUserIds = $task->assignments->pluck('user_id');

        $toCreate = $assignedTo->diff($existingUserIds);
        $toDelete = $existingUserIds->diff($assignedTo);

        Assignment::where('task_id', $task->id)
            ->whereIn('user_id', $toDelete)
            ->delete();

        foreach ($toCreate as $userId) {
            Assignment::create([
                'user_id' => $userId,
                'task_id' => $task->id,
                'assigned_by' => Auth::id(),
                'project_edition_id' => $bag->project_edition_id ?? null,
                'project_id' => $bag->project_id ?? null,
            ]);
        }
    }

    public function model()
    {
        return $this->model;
    }
}


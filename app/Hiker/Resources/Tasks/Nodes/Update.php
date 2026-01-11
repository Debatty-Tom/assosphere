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

class Update extends Node implements Saveable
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

        $this->model = $trip->resource()->modelOrNew();
        $this->model->title = $bag->title;
        $this->model->description = $bag->description;
        $this->model->date = $bag->date;
        $this->model->status = $trip->resource()->status ?? TaskStatus::Pending->value;
        $this->model->organization_id = $this->getCurrentOrganization()->id;

        $this->model->save();

        $this->editAssignments($trip, $bag);
    }

    public function model()
    {
        return $this->model;
    }

    protected function editAssignments(Trip $trip, Baggage $bag)
    {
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

}


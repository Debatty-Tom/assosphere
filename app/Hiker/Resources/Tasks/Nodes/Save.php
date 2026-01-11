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

class Save extends Node implements Saveable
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

        $this->newAssignments($this->model->id, $bag);
    }

    public function model()
    {
        return $this->model;
    }

    protected function newAssignments($taskId, Baggage $bag)
    {
        $assignedTo = json_decode($bag->assigned_to, true) ?? [];

        foreach ($assignedTo as $userId){
            Assignment::create([
                'user_id' => $userId,
                'task_id' => $taskId,
                'assigned_by' => Auth::id(),
                'project_edition_id' => $bag->project_edition_id ?? null,
                'project_id' => $bag->project_edition_id ?? null,
            ]);
        }
    }
}


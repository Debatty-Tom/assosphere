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

class NewAssignment extends Node implements Saveable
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
        $assignedTo = json_decode($bag->assigned_to, true) ?? [];

        foreach ($assignedTo as $userId){
            if (!$userId) {
                continue;
            }

            Assignment::create([
                'user_id' => $userId,
                'task_id' => $trip->resource()->id,
                'assigned_by' => Auth::id(),
                'project_edition_id' => $bag->project_edition_id ?? null,
                'project_id' => $bag->project_edition_id ?? null,
            ]);
        }
    }

    public function model()
    {
        return $this->model;
    }
}


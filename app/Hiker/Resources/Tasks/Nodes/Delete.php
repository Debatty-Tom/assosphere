<?php

namespace App\Hiker\Resources\Tasks\Nodes;

use Hiker\Tracks\Node;
use Hiker\Tracks\Nodes\Runnable;
use Hiker\Tracks\Trips\Trip;

class Delete extends Node implements Runnable
{
    public function execute(Trip $trip): void
    {
        $task = $trip->resource()->model();

        foreach ($task->assignments as $assignment) {
            $assignment->delete();
        }

        $task->delete();
    }
}

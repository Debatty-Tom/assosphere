<?php

namespace App\Hiker\Resources\ProjectEditions\Nodes;

use App\Hiker\Resources\Projects\Project as ProjectResource;
use App\Models\Project;
use Hiker\Tracks\Nodes\Chain;
use Hiker\Tracks\Trips\Trip;

class ChainOnProject extends Chain
{
    /**
     * Check if the chainable node should execute.
     *
     * @return bool
     */
    public function execute(Trip $trip)
    {
        $project = Project::find($trip->baggage()->project_id);

        $this->chain(
            flowable: new ProjectResource($project),
            baggage: $trip->baggage(),
            trip: $trip
        );
    }
}

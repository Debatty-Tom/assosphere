<?php

namespace App\Hiker\Resources\Tasks\Nodes;

use App\Support\HasOrganization;
use Hiker\Tracks\Node;
use Hiker\Tracks\Nodes\Runnable;
use Hiker\Tracks\Trips\Trip;
use function GuzzleHttp\json_encode;

class PrepareTask extends Node implements Runnable
{
    use HasOrganization;

    public function execute(Trip $trip): void
    {
        $model = $trip->resource()->model();

        $assignment = $trip->resource()->assignments?->first();

        $userIds = $trip->resource()
            ->assignments
            ?->pluck('user_id')
            ->toArray() ?? [];

        $projectId = $assignment->project?->id;
        $editionId = $assignment->projectEdition?->id;

        $this->set('title', $model->title);
        $this->set('description', $model->description);
        $this->set('date', $model->date);
        $this->set('project_id', $projectId ? (string) $projectId : null);
        $this->set('project_edition_id', $editionId ? (string) $editionId : null);
        $this->set('assigned_to', json_encode($userIds));
    }
}

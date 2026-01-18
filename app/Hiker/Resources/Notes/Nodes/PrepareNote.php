<?php

namespace App\Hiker\Resources\Notes\Nodes;

use App\Support\HasOrganization;
use Hiker\Tracks\Node;
use Hiker\Tracks\Nodes\Runnable;
use Hiker\Tracks\Trips\Trip;

class PrepareNote extends Node implements Runnable
{
    use HasOrganization;

    public function execute(Trip $trip): void
    {
        $model = $trip->resource()->model();

        $projectId = $trip->resource()->project?->id;
        $editionId = $trip->resource()->projectEdition?->id;

        $this->set('title', $model->title);
        $this->set('note', $model->note);
        $this->set('project_id', $projectId ? (string) $projectId : null);
        $this->set('project_edition_id', $editionId ? (string) $editionId : null);
    }
}

<?php

namespace App\Hiker\Resources\Notes\Nodes;

use App\HasOrganization;
use Hiker\Tracks\Node;
use Hiker\Tracks\Nodes\Saveable;
use Hiker\Tracks\Trips\Trip;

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
        $this->model->note = $bag->note;
        $this->model->author_id = $trip->user()->id;
        $this->model->project_id = $bag->project ?? null;
        $this->model->project_edition_id = $bag->project_edition ?? null;
        $this->model->organization_id = $this->getCurrentOrganization()->id;

        $this->model->save();
    }

    public function model()
    {
        return $this->model;
    }
}

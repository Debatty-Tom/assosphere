<?php

namespace App\Hiker\Resources\FileCategories\Nodes;

use App\HasOrganization;
use Hiker\Tracks\Node;
use Hiker\Tracks\Nodes\Runnable;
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
        $organization = $this->getCurrentOrganization();

        $this->model = $trip->resource()->modelOrNew();
        $this->model->name = $bag->name;
        $this->model->organization_id = $organization->id;

        $this->model->save();
    }

    public function model()
    {
        return $this->model;
    }
}

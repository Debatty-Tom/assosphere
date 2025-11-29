<?php

namespace App\Hiker\Resources\ProjectEditions\Nodes;

use Hiker\Tracks\Node;
use Hiker\Tracks\Nodes\Runnable;
use Hiker\Tracks\Nodes\Saveable;
use Hiker\Tracks\Trips\Trip;

class Save extends Node implements Saveable
{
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
        $this->model->date = $bag->date;
        $this->model->description = $bag->description;
        $this->model->project_id = basename(session()->previousUrl());

        $this->model->save();
    }

    public function model()
    {
        return $this->model;
    }
}

<?php

namespace App\Hiker\Resources\Notes\Nodes;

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
        $this->model->title = $bag->title;
        $this->model->note = $bag->note;
        $this->model->author_id = $trip->user()->id;
        $this->model->project_id = $bag->project_id ?? null;
        $this->model->project_edition_id = $bag->project_edition_id ?? null;

        $this->model->save();
    }

    public function model()
    {
        return $this->model;
    }
}

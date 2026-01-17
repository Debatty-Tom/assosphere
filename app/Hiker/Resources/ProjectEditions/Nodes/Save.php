<?php

namespace App\Hiker\Resources\ProjectEditions\Nodes;

use Hiker\Tracks\Node;
use Hiker\Tracks\Nodes\Runnable;
use Hiker\Tracks\Nodes\Saveable;
use Hiker\Tracks\Trips\Trip;
use Illuminate\Support\Carbon;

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
        $date = json_decode($bag->date, true);

        $this->model = $trip->resource()->modelOrNew();
        $this->model->start_date = isset($date['from'])
            ? Carbon::parse($date['from'])
            : null;
        $this->model->end_date = isset($date['to'])
            ? Carbon::parse($date['to'])
            : null;
        $this->model->description = $bag->description;
        $this->model->project_id = $bag->project_id;
        $this->model->save();
    }

    public function model()
    {
        return $this->model;
    }
}

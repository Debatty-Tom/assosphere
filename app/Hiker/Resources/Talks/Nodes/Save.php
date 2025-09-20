<?php

namespace App\Hiker\Resources\Talks\Nodes;

use Hiker\Tracks\Node;
use Hiker\Tracks\Nodes\Saveable;
use Hiker\Tracks\Trips\Trip;

class Save extends Node implements Saveable
{
    /**
     * The model
     */
    protected $model;

    /**
     * Run the saveable node
     *
     * @param \Hiker\Tracks\Trips\Trip $trip
     * @return void
     */
    public function execute(Trip $trip)
    {
        $bag = $trip->baggage();

        $this->model = $trip->resource()->modelOrNew();
        $this->model->name = $bag->name;
        $this->model->description = $bag->description;
        $this->model->notes = $bag->notes;
        $this->model->speaker_id = $bag->speaker_id;
        $this->model->starts_at = $this->model->starts_at ?? now();
        $this->model->ends_at = $this->model->ends_at ?? now()->addHour();

        $this->model->save();
    }

    /**
     * Get the saved model
     *
     * @return mixed
     */
    public function model()
    {
        return $this->model;
    }
}

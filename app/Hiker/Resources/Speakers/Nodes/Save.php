<?php

namespace App\Hiker\Resources\Speakers\Nodes;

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
        $this->model->bio = $bag->bio;
        $this->model->picture = $this->model->picture ?? 'speakers/james-books.svg';
        $this->model->phone = $bag->phone;
        $this->model->email = $bag->email;
        $this->model->origin = $bag->origin;
        $this->model->timezone = $bag->timezone;
        $this->model->url = $bag->url;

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

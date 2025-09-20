<?php

namespace App\Hiker\Resources\Articles\Nodes;

use App\Models\Article;
use Hiker\Tracks\Node;
use Hiker\Tracks\Nodes\Saveable;
use Hiker\Tracks\Trips\Trip;

class Save extends Node implements Saveable
{
    protected Article $model;

    public function execute(Trip $trip)
    {
        $bag = $trip->baggage();
        ray($bag->all());

        $this->model = $trip->resource()->modelOrNew();
        $this->model->title = $bag->title;
        $this->model->content = $bag->content;

        $this->model->save();
    }

    public function model()
    {
        return $this->model;
    }
}

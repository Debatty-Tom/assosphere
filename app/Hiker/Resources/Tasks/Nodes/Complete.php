<?php

namespace App\Hiker\Resources\Tasks\Nodes;

use App\TaskSatus;
use Hiker\Tracks\Node;
use Hiker\Tracks\Nodes\Runnable;
use Hiker\Tracks\Nodes\Saveable;
use Hiker\Tracks\Trips\Trip;

class Complete extends Node implements Saveable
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
        $this->model = $trip->resource()->modelOrNew();
        $this->model->status = TaskSatus::Completed->value;

        $this->model->save();
    }

    public function model()
    {
        return $this->model;
    }
}

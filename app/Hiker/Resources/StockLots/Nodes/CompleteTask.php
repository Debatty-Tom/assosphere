<?php

namespace App\Hiker\Resources\StockLots\Nodes;

use App\Support\HasOrganization;
use App\Support\LotAvailability;
use App\Support\LotStatus;
use App\Support\TaskStatus;
use Hiker\Tracks\Node;
use Hiker\Tracks\Nodes\Saveable;
use Hiker\Tracks\Trips\Trip;

class CompleteTask extends Node implements Saveable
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
        $this->model = $trip->resource()->assignment->task;
        $this->model->status = TaskStatus::Completed->value;

        $this->model->save();
    }

    public function model()
    {
        return $this->model;
    }
}


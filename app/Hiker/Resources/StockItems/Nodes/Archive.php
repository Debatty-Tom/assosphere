<?php

namespace App\Hiker\Resources\StockItems\Nodes;

use Hiker\Tracks\Node;
use Hiker\Tracks\Nodes\Runnable;
use Hiker\Tracks\Trips\Trip;

class Archive extends Node implements Runnable
{
    public function execute(Trip $trip): void
    {
        $model = $trip->resource()->model();

        $model->archived = true;
        $model->save();

        $model->delete();
    }
}

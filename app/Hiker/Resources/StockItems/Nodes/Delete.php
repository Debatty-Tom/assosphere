<?php

namespace App\Hiker\Resources\stockitems\Nodes;

use Hiker\Tracks\Node;
use Hiker\Tracks\Nodes\Runnable;
use Hiker\Tracks\Trips\Trip;

class Delete extends Node implements Runnable
{
    public function execute(Trip $trip): void
    {
        $trip->resource()->model()->delete();
    }
}

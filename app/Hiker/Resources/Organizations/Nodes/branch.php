<?php

namespace App\Hiker\Resources\Organizations\Nodes;

use Hiker\Tracks\Node;
use Hiker\Tracks\Nodes\Runnable;
use Hiker\Tracks\Trips\Trip;

class branch extends Node implements Runnable
{
    public function execute(Trip $trip): void
    {
        // $this->set('foo', 'bar');
    }
}

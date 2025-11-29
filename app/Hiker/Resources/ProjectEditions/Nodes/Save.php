<?php

namespace App\Hiker\Resources\ProjectEditions\Nodes;

use Hiker\Tracks\Node;
use Hiker\Tracks\Nodes\Runnable;
use Hiker\Tracks\Trips\Trip;

class Save extends Node implements Runnable
{
    public function execute(Trip $trip): void
    {
        // $this->set('foo', 'bar');
    }
}

<?php

namespace App\Hiker\Resources\FileCategories\Nodes;

use App\Hiker\Resources\Files\File;
use App\Support\HasOrganization;
use Hiker\Tracks\Node;
use Hiker\Tracks\Nodes\Chain;
use Hiker\Tracks\Nodes\Saveable;
use Hiker\Tracks\Trips\Trip;

class ChainOnFiles extends Chain
{
    /**
     * Check if the chainable node should execute.
     *
     * @return bool
     */
    public function execute(Trip $trip)
    {
        $this->chain(
            flowable: new File,
            baggage: $trip->baggage(),
            trip: $trip
        );
    }
}

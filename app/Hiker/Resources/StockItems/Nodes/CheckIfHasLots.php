<?php

namespace App\Hiker\Resources\StockItems\Nodes;

use Hiker\Tracks\Node;
use Hiker\Tracks\Nodes\Decidable;
use Hiker\Tracks\Nodes\Runnable;
use Hiker\Tracks\Trips\Trip;

class CheckIfHasLots extends Node implements Decidable
{
    public function execute(Trip $trip): void
    {
        $item = $trip->resource();

        $this->set(
            'form_type',
            count($item->stockLots) > 0 ? 'archive' : 'delete',
        );
    }

    public function decision()
    {
        return $this->get('form_type');
    }
}

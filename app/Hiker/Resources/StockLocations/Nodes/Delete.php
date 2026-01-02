<?php

namespace App\Hiker\Resources\StockLocations\Nodes;

use App\Models\StockLocation;
use Hiker\Tracks\Baggage;
use Hiker\Tracks\Node;
use Hiker\Tracks\Nodes\Runnable;
use Hiker\Tracks\Trips\Trip;

class Delete extends Node implements Runnable
{
    public function execute(Trip $trip): void
    {
        $location = $trip->resource()->model();

        $bag = $trip->baggage();

        $this->updateStockLots($location, $bag);

        $location->delete();
    }

    protected function updateStockLots(StockLocation $location, Baggage $bag): void
    {
        if ($lots = $location->stockLots) {
            foreach ($lots as $lot) {
                $key = 'lot-' . $lot->id;
                $newLocation = $bag->all ?? $bag->$key;

                $lot->stock_location_id = $newLocation;
                $lot->updated_at = now();
                $lot->save();
            }
        }
    }
}

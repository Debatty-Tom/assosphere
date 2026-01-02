<?php

namespace App\Hiker\Resources\StockCategories\Nodes;

use Hiker\Tracks\Node;
use Hiker\Tracks\Nodes\Runnable;
use Hiker\Tracks\Trips\Trip;

class Delete extends Node implements Runnable
{
    public function execute(Trip $trip): void
    {
        foreach ($trip->resource()->model()->stockItems as $stockItem) {
            $stockItem->stock_category_id = $trip->baggage()->stock_category;
            $stockItem->updated_at = now();
            $stockItem->save();
        }

        $trip->resource()->model()->delete();
    }
}

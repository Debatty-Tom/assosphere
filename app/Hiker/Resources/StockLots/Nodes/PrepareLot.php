<?php

namespace App\Hiker\Resources\StockLots\Nodes;

use App\Support\HasOrganization;
use Brick\Money\Money;
use Hiker\Tracks\Node;
use Hiker\Tracks\Nodes\Runnable;
use Hiker\Tracks\Trips\Trip;
use function GuzzleHttp\json_encode;

class PrepareLot extends Node implements Runnable
{
    use HasOrganization;

    public function execute(Trip $trip): void
    {
        $model = $trip->resource()->model();

        $this->set('location_id', (string) $model->stockLocation->id);
        $this->set('price', Money::ofMinor($model->price_amount, $model->price_currency)->getAmount()->toFloat());
    }
}

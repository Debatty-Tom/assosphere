<?php

namespace App\Hiker\Resources\StockCategories\Nodes;

use App\Support\HasOrganization;
use Hiker\Tracks\Node;
use Hiker\Tracks\Nodes\Runnable;
use Hiker\Tracks\Trips\Trip;
use function GuzzleHttp\json_encode;

class PrepareCategory extends Node implements Runnable
{
    use HasOrganization;

    public function execute(Trip $trip): void
    {
        $model = $trip->resource()->model();

        $this->set('name', $model->name);
        $this->set('color', $model->color);
        $this->set('expiration_date', filter_var($model->expiration_date, FILTER_VALIDATE_BOOL));
    }
}


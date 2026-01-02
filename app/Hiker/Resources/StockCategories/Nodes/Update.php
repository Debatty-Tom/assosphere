<?php

namespace App\Hiker\Resources\StockCategories\Nodes;

use App\HasOrganization;
use App\Hiker\Resources\StockCategories\StockCategory;
use Hiker\Tracks\Node;
use Hiker\Tracks\Nodes\Saveable;
use Hiker\Tracks\Trips\Trip;

class Update extends Node implements Saveable
{
    use HasOrganization;

    protected $model;

    /**
     * Run the saveable node
     *
     * @param \Hiker\Tracks\Trips\Trip $trip
     * @return void
     */
    public function execute(Trip $trip): void
    {
        $bag = $trip->baggage();

        $this->model = $trip->resource()->modelOrNew();
        $this->model->name = $bag->name;
        $this->model->color = $bag->color;
        $this->model->expiration_date = (bool) $bag->expiration_date;
        $this->model->organization_id = $this->getCurrentOrganization()->id;
        $this->model->updated_at = now();

        $this->model->save();
    }

    public function model()
    {
        return $this->model;
    }
}

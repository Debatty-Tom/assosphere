<?php

namespace App\Hiker\Resources\StockItems\Nodes;

use App\HasOrganization;
use App\Hiker\Resources\StockItems\StockItem;
use Hiker\Tracks\Node;
use Hiker\Tracks\Nodes\Runnable;
use Hiker\Tracks\Nodes\Saveable;
use Hiker\Tracks\Trips\Trip;

class Save extends Node implements Saveable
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

        $resource = app(StockItem::class);

        $this->model = $resource->modelOrNew();
        $this->model->name = $bag->name;
        $this->model->stock_category_id = $bag->category;
        $this->model->organization_id = $this->getCurrentOrganization()->id;

        $this->model->save();
    }

    public function model()
    {
        return $this->model;
    }
}

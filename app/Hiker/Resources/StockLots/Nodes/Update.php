<?php

namespace App\Hiker\Resources\StockLots\Nodes;

use App\Support\HasOrganization;
use App\Support\LotStatus;
use Brick\Money\Money;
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

        $price = Money::of($bag->price, 'EUR')->getMinorAmount()->toInt();

        $this->model = $trip->resource()->model();
        $this->model->stock_item_id = $bag->stock_item_id;
        $this->model->stock_location_id = $bag->location_id ?? $bag->stock_location_id;
        $this->model->quantity = $bag->quantity;
        $this->model->price_amount = $price;
        $this->model->expiration_date = $bag->expiration_date;

        $this->model->save();

        $this->modifyTaskIfNeeded($trip);
    }

    public function model()
    {
        return $this->model;
    }

    protected function modifyTaskIfNeeded(Trip $trip): void
    {
        if ($assignement = $trip->resource()->stockAssignment) {
            $tasks = $assignement->projectEdition->tasks;

        }

    }
}


<?php

namespace App\Hiker\Resources\StockLots\Nodes;

use App\Models\StockLot;
use App\Support\HasOrganization;
use App\Support\LotAvailability;
use App\Support\LotStatus;
use Brick\Money\Money;
use Hiker\Tracks\Node;
use Hiker\Tracks\Nodes\Saveable;
use Hiker\Tracks\Trips\Trip;

class ConfirmBuy extends Node implements Saveable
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

        $model = $bag->lot ? StockLot::find($bag->lot): $trip->resource()->model();

        $this->model = $model;
        $this->model->stock_location_id = $bag->location_id;
        $this->model->expiration_date = $bag->expiration_date;
        $this->model->price_amount = $price;
        $this->model->status = LotStatus::InStock->value;

        $this->model->save();
    }

    public function model()
    {
        return $this->model;
    }
}


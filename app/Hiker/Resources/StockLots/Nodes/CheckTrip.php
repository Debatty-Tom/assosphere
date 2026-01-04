<?php

namespace App\Hiker\Resources\StockLots\Nodes;

use App\Support\LotFormType;
use App\Support\TaskType;
use Hiker\Tracks\Node;
use Hiker\Tracks\Nodes\Decidable;
use Hiker\Tracks\Nodes\Runnable;
use Hiker\Tracks\Trips\Trip;

class CheckTrip extends Node implements Decidable
{
    public function execute(Trip $trip): void
    {
        $bag = $trip->baggage();

        $this->set(
            'form_type',
            $bag->form_type ?? LotFormType::StockLot->value,
        );
    }

    public function decision()
    {
        return $this->get('form_type');
    }
}

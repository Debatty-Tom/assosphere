<?php

namespace App\Hiker\Resources\FileCategories\Nodes;

use App\Models\FileCategory;
use Hiker\Tracks\Node;
use Hiker\Tracks\Nodes\Runnable;
use Hiker\Tracks\Trips\Trip;

class Prepare extends Node implements Runnable
{
    public function execute(Trip $trip)
    {
        $model = $trip->baggage()->id ? FileCategory::find($trip->baggage()->id) : null;

        if ($model) {
            $this->set('name', $model->name);
            $this->set('color', $model->color);
        }
    }
}

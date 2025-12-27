<?php

namespace App\Hiker\Resources\Files\Nodes;

use App\Files\File;
use Hiker\Tracks\Node;
use Hiker\Tracks\Nodes\Runnable;
use Hiker\Tracks\Trips\Trip;

class Delete extends Node implements Runnable
{
    public function execute(Trip $trip): void
    {
        if ($model = $trip->resource()->model()) {
            $fileToDelete = File::of($model->src, 'local');
            $fileToDelete->clearFile();

            $model->delete();
        }
    }
}

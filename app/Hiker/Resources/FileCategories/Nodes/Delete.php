<?php

namespace App\Hiker\Resources\FileCategories\Nodes;

use App\Files\File;
use App\Models\FileCategory;
use Hiker\Tracks\Node;
use Hiker\Tracks\Nodes\Deleteable;
use Hiker\Tracks\Nodes\Runnable;
use Hiker\Tracks\Trips\Trip;

class Delete extends Node implements Deleteable
{
    public function execute(Trip $trip): void
    {
        $category = FileCategory::find($trip->baggage()->id);

        $category->delete();
    }
}

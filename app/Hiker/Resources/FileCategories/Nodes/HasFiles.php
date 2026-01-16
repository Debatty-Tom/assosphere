<?php

namespace App\Hiker\Resources\FileCategories\Nodes;

use App\Models\FileCategory;
use Hiker\Tracks\Node;
use Hiker\Tracks\Nodes\Decidable;
use Hiker\Tracks\Nodes\Runnable;
use Hiker\Tracks\Trips\Trip;
use staabm\SideEffectsDetector\SideEffect;

class HasFiles extends Node implements Decidable
{
    public function execute(Trip $trip)
    {
        $category = FileCategory::find($trip->baggage()->id);

        $this->set(
            'files',
            $category->files()->exists()
        );
    }

    public function decision()
    {
        return $this->get('files');
    }
}

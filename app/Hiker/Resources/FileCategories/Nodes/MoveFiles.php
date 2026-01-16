<?php

namespace App\Hiker\Resources\FileCategories\Nodes;

use App\Models\File;
use App\Models\FileCategory;
use Hiker\Tracks\Node;
use Hiker\Tracks\Nodes\Runnable;
use Hiker\Tracks\Trips\Trip;

class MoveFiles extends Node implements Runnable
{
    public function execute(Trip $trip): void
    {
        $bag = $trip->baggage();
        $category = FileCategory::find($bag->id);

        $newCategory = $bag->category;

        $category->files()->each(function (File $file) use ($newCategory) {
           $file->file_category_id = $newCategory;
           $file->save();
        });
    }
}

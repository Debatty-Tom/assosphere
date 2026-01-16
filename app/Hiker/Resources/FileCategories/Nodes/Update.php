<?php

namespace App\Hiker\Resources\FileCategories\Nodes;

use App\Models\FileCategory;
use App\Support\HasOrganization;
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

        $this->model = FileCategory::find($bag->id);
        $this->model->name = $bag->name;
        $this->model->color = $bag->color;

        $this->model->save();
    }

    public function model()
    {
        return $this->model;
    }
}

<?php

namespace App\Hiker\Resources\Files\Nodes;

use App\Files\File;
use App\Support\HasOrganization;
use Hiker\Tracks\Node;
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

        $file = $this->getFile($trip, $bag);

        $this->model = $trip->resource()->modelOrNew();
        $this->model->label = $bag->name;
        $this->model->description = $bag->description;
        $this->model->src = $file->diskPath();
        $this->model->file_category_id = $bag->category;
        $this->model->organization_id = $this->getCurrentOrganization()->id;

        $this->model->save();
    }

    protected function getFile($trip, $bag): File
    {
        if ($trip->resource()->model()->id) {
            if ($trip->resource()->model()->src !== $bag->src) {
                $oldFile = File::of($trip->resource()->model()->src, 'local');
                $oldFile->clearFile();

                return $this->newFile($bag);
            }

            return File::of(diskPath: $trip->resource()->model()->src, disk: 'local');
        }

        return $this->newFile($bag);
    }

    /**
     * Set a new BookingFile
     */
    protected function newFile($bag): File
    {
        $file = File::of(diskPath: $bag->src, disk: 'local');
        $newFile = File::upload($file);

        $file->moveTo($newFile)->clearTemp($file);

        return $newFile;
    }

    public function model()
    {
        return $this->model;
    }
}

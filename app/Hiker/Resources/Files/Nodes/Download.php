<?php

namespace App\Hiker\Resources\Files\Nodes;

use App\Files\File;
use Hiker\Notifications\Toast;
use Hiker\Tracks\Node;
use Hiker\Tracks\Nodes\Downloadable;
use Hiker\Tracks\Trips\Trip;

class Download extends Node implements Downloadable
{
    protected File $file;

    public function execute(Trip $trip)
    {
        $this->file = File::of($trip->resource()->model()->src);

        auth()->user()->notify(Toast::make()->title('Téléchargement de'.$trip->resource()->label)->modifiers('success'));
        $this->history('download');
    }

    /**
     * Return the download file path.
     *
     * @return string
     */
    public function path()
    {
        return $this->file->fullpath();
    }

    /**
     * Return the download file name.
     *
     * @return string
     */
    public function filename()
    {
        return $this->file->filename();
    }
}

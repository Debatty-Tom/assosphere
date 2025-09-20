<?php

namespace App\Hiker\Resources\Speakers;

use Hiker\Tracks\FlowsRepository;
use Hiker\Tracks\Roadmap;

class SpeakerFlows extends FlowsRepository
{
    /**
     * Draft a new Speaker resouce
     */
    public function draft(): Roadmap
    {
        return roadmap()
            ->show(Forms\SpeakerForm::class)
            ->chain('create');
    }

    /**
     * Create a Speaker resource
     */
    public function create(): Roadmap
    {
        return roadmap()
            ->save(Nodes\Save::class)
            ->chain('read');
    }

    /**
     * Edit a Speaker resource
     */
    public function edit(): Roadmap
    {
        return roadmap()
            ->show(Forms\SpeakerForm::class)
            ->chain('update');
    }

    /**
     * Update a Speaker resource
     */
    public function update(): Roadmap
    {
        return roadmap()
            ->save(Nodes\Save::class)
            ->chain('read');
    }

    /**
     * Display a Speaker resource
     */
    public function read(): Roadmap
    {
        return roadmap()
            ->show(Views\SingleView::class);
    }

    /**
     * Remove a Speaker resource
     */
    public function remove(): Roadmap
    {
        return roadmap()
            //
            ->chain('delete');
    }

    /**
     * Delete a Speaker resource
     */
    public function delete(): Roadmap
    {
        return roadmap()
            //
            ->chain('index');
    }
}

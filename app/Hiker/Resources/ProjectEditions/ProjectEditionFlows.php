<?php

namespace App\Hiker\Resources\ProjectEditions;

use App\Hiker\Resources\ProjectEditions\Nodes\ChainOnProject;
use Hiker\Models\Trip;
use Hiker\Tracks\FlowsRepository;
use Hiker\Tracks\Roadmap;

class ProjectEditionFlows extends FlowsRepository
{
    public function draft(): Roadmap
    {
        return roadmap()
            ->setTransitory()
            ->show(Forms\ProjectEditionForm::class)
            ->chain('create');
    }

    public function create(): Roadmap
    {
        return roadmap()
            ->save(Nodes\Save::class)
            ->chain('read');
    }

    public function edit(): Roadmap
    {
        return roadmap()
            ->setTransitory()
            ->show(Forms\ProjectEditionForm::class)
            ->chain('update');

    }

    public function update(): Roadmap
    {
        return roadmap()
            ->save(Nodes\Save::class)
            ->chain('read');
    }

    public function read(): Roadmap
    {
        return roadmap()
            ->setTransitory()
            ->show(Views\SingleView::class);
    }

    public function remove(): Roadmap
    {
        return roadmap()
            ->setTransitory()
            ->show(Forms\DeleteForm::class)
            ->chain('delete');
    }

    public function delete(): Roadmap
    {
        return roadmap()
            ->run(Nodes\Delete::class)
            ->chain('read', Nodes\ChainOnProject::class);
    }
}

<?php

namespace App\Hiker\Resources\Projects;

use Hiker\Tracks\FlowsRepository;
use Hiker\Tracks\Roadmap;

class ProjectFlows extends FlowsRepository
{
    public function draft(): Roadmap
    {
        return roadmap()
            ->setTransitory()
            ->show(Forms\ProjectForm::class)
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
            ->show(Forms\ProjectForm::class)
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
            ->chain('index');
    }

    public function restore(): Roadmap
    {
        return roadmap()
            ->run(Nodes\Restore::class)
            ->chain('read');
    }
}

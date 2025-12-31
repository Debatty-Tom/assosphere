<?php

namespace App\Hiker\Resources\Organizations;

use Hiker\Tracks\FlowsRepository;
use Hiker\Tracks\Roadmap;

class OrganizationFlows extends FlowsRepository
{
    public function draft(): Roadmap
    {
        return roadmap()
            //
            ->chain('create');
    }

    public function create(): Roadmap
    {
        return roadmap()
            //
            ->chain('read');
    }

    public function edit(): Roadmap
    {
        return roadmap()
            //
            ->chain('update');
    }

    public function update(): Roadmap
    {
        return roadmap()
            //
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
            //
            ->chain('delete');
    }

    public function delete(): Roadmap
    {
        return roadmap()
            //
            ->chain('index');
    }

    public function switch(): Roadmap
    {
        return roadmap()
            ->setTransitory()
            ->run(Nodes\Run::class);
    }
}

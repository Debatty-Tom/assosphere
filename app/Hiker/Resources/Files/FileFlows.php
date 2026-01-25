<?php

namespace App\Hiker\Resources\Files;

use Hiker\Tracks\FlowsRepository;
use Hiker\Tracks\Roadmap;

class FileFlows extends FlowsRepository
{
    public function index(): Roadmap
    {
        return roadmap()
            ->setTransitory()
            ->show(Views\IndexView::class);
    }
    public function draft(): Roadmap
    {
        return roadmap()
            ->setTransitory()
            ->show(Forms\FileForm::class)
            ->chain('create');
    }

    public function create(): Roadmap
    {
        return roadmap()
            ->save(Nodes\Save::class)
            ->chain('index');
    }

    public function edit(): Roadmap
    {
        return roadmap()
            ->setTransitory()
            ->show(Forms\FileForm::class)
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
            ->download(Nodes\Download::class);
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
            ->run(Nodes\Delete::class)
            ->chain('index');
    }
}

<?php

namespace App\Hiker\Resources\FileCategories;

use App\Hiker\Resources\FileCategories\Nodes\ChainOnFiles;
use App\Hiker\Resources\Files\File;
use Hiker\Tracks\FlowsRepository;
use Hiker\Tracks\Roadmap;

class FileCategoryFlows extends FlowsRepository
{
    public function draft(): Roadmap
    {
        return roadmap()
            ->setTransitory()
            ->show(Forms\FileCategoryForm::class)
            ->chain('create');
    }

    public function create(): Roadmap
    {
        return roadmap()
            ->save(Nodes\Save::class)
            ->chain('index', ChainOnFiles::class);
    }

    public function edit(): Roadmap
    {
        return roadmap()
            ->setTransitory()
            ->run(Nodes\Prepare::class)
            ->show(Forms\FileCategoryForm::class)
            ->chain('update');
    }

    public function update(): Roadmap
    {
        return roadmap()
            ->save(Nodes\Update::class)
            ->chain('index', ChainOnFiles::class);
    }

    public function read(): Roadmap
    {
        return roadmap();
    }

    public function remove(): Roadmap
    {
        return roadmap()
            ->branch(Nodes\HasFiles::class, function($outcome){
                $outcome->is(true)
                    ->setTransitory()
                    ->show(Forms\MoveFilesForm::class)
                    ->chain('move');

                $outcome->is(false)
                    ->show(Forms\DeleteForm::class)
                    ->chain('delete');
            })
            ->chain('index', ChainOnFiles::class);
    }

    public function move(): Roadmap
    {
        return roadmap()
            ->setTransitory()
            ->run(Nodes\MoveFiles::class)
            ->chain('delete');
    }

    public function delete(): Roadmap
    {
        return roadmap()
            ->delete(Nodes\Delete::class);
    }
}

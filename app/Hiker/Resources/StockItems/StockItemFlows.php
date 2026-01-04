<?php

namespace App\Hiker\Resources\StockItems;

use Hiker\Tracks\FlowsRepository;
use Hiker\Tracks\Roadmap;

class StockItemFlows extends FlowsRepository
{
    public function draft(): Roadmap
    {
        return roadmap()
            ->setTransitory()
            ->show(Forms\StockItemForm::class)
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
            ->show(Forms\StockItemForm::class)
            ->chain('update');
    }

    public function update(): Roadmap
    {
        return roadmap()
            ->save(Nodes\Update::class)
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
            ->branch(Nodes\CheckIfHasLots::class, function ($outcome) {
                $outcome->is('archive')
                    ->show(Forms\ArchiveForm::class)
                    ->chain('archive');

                $outcome->is('delete')
                    ->show(Forms\DeleteForm::class)
                    ->chain('delete');
            });
    }

    public function delete(): Roadmap
    {
        return roadmap()
            ->run(Nodes\Delete::class)
            ->chain('index');
    }

    public function archive(): Roadmap
    {
        return roadmap()
            ->run(Nodes\Archive::class)
            ->chain('index');
    }
}

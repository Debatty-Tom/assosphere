<?php

namespace App\Hiker\Resources\StockCategories;

use Hiker\Tracks\FlowsRepository;
use Hiker\Tracks\Roadmap;

class StockCategoryFlows extends FlowsRepository
{
    public function draft(): Roadmap
    {
        return roadmap()
            ->setTransitory()
            ->show(Forms\StockCategoryForm::class)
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
            ->run(Nodes\PrepareCategory::class)
            ->show(Forms\StockCategoryForm::class)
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
}

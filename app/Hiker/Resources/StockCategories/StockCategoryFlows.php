<?php

namespace App\Hiker\Resources\StockCategories;

use Hiker\Tracks\FlowsRepository;
use Hiker\Tracks\Roadmap;

class StockCategoryFlows extends FlowsRepository
{
    public function index(): Roadmap
    {
        return roadmap()
            ->setTransitory()
            ->show(Views\indexView::class);
    }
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
        return roadmap();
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
}

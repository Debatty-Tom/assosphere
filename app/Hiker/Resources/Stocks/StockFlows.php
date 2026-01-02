<?php

namespace App\Hiker\Resources\Stocks;

use Hiker\Tracks\FlowsRepository;
use Hiker\Tracks\Roadmap;
use App\Hiker\Resources\StockItems\Forms\StockItemForm;
use App\Hiker\Resources\StockItems\Nodes\Save as StockItemSave;
use App\Hiker\Resources\StockCategories\Forms\StockCategoryForm;
use App\Hiker\Resources\StockCategories\Nodes\Save as StockCategorySave;
use App\Hiker\Resources\StockLocations\Forms\StockLocationForm;
use App\Hiker\Resources\StockLocations\Nodes\Save as StockLocationSave;

class StockFlows extends FlowsRepository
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

    public function stockItemDraft(): Roadmap
    {
        return roadmap()
            ->setTransitory()
            ->show(StockItemForm::class)
            ->chain('stockItemCreate');
    }

    public function stockItemCreate(): Roadmap
    {
        return roadmap()
            ->save(StockItemSave::class)
            ->chain('index');
    }

    public function stockCategoryDraft(): Roadmap
    {
        return roadmap()
            ->setTransitory()
            ->show(StockCategoryForm::class)
            ->chain('stockCategoryCreate');
    }

    public function stockCategoryCreate(): Roadmap
    {
        return roadmap()
            ->save(StockCategorySave::class)
            ->chain('index');
    }

    public function stockLocationDraft(): Roadmap
    {
        return roadmap()
            ->setTransitory()
            ->show(StockLocationForm::class)
            ->chain('stockLocationCreate');
    }

    public function stockLocationCreate(): Roadmap
    {
        return roadmap()
            ->save(StockLocationSave::class)
            ->chain('index');
    }
}

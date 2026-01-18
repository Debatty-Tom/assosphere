<?php

namespace App\Hiker\Resources\StockLots;

use App\Support\LotFormType;
use Hiker\Tracks\FlowsRepository;
use Hiker\Tracks\Roadmap;

class StockLotFlows extends FlowsRepository
{
    public function draft(): Roadmap
    {
        return roadmap()
            ->setTransitory()
            ->branch(Nodes\CheckTrip::class, function ($outcome) {
                $outcome->is(LotFormType::ProjectEdition->value)
                    ->show(Forms\LotItemForm::class)
                    ->show(Forms\ProjectEditionLotForm::class)
                    ->chain('editionCreate');

                $outcome->is(LotFormType::Other->value)
                    ->show(Forms\LotItemForm::class)
                    ->show(Forms\StockLotForm::class)
                    ->chain('create');

                $outcome->is(LotFormType::StockLot->value)
                    ->show(Forms\StockLotForm::class)
                    ->chain('create');
            });
    }

    public function create(): Roadmap
    {
        return roadmap()
            ->save(Nodes\Save::class)
            ->chain('read');
    }

    public function editionCreate(): Roadmap
    {
        return roadmap()
            ->save(Nodes\SaveEditionLot::class)
            ->chain('read');
    }

    public function edit(): Roadmap
    {
        return roadmap()
            ->setTransitory()
            ->run(Nodes\PrepareLot::class)
            ->show(Forms\StockLotForm::class)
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
            ->show(Forms\DeleteForm::class)
            ->chain('delete');
    }

    public function delete(): Roadmap
    {
        return roadmap()
            ->run(Nodes\Delete::class)
            ->chain('index');
    }

    public function buy(): Roadmap
    {
        return roadmap()
            ->setTransitory()
            ->show(Forms\BuyForm::class)
            ->chain('saveBuy');
    }

    public function saveBuy(): Roadmap
    {
        return roadmap()
            ->save(Nodes\ConfirmBuy::class)
            ->save(Nodes\CompleteTask::class)
            ->chain('read');
    }
}

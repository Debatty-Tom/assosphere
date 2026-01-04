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
            ->show(Forms\LotItemForm::class)
            ->branch(Nodes\CheckTrip::class, function ($outcome) {
                $outcome->is(LotFormType::ProjectEdition->value)
                    ->show(Forms\ProjectEditionLotForm::class)
                    ->chain('editionCreate');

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

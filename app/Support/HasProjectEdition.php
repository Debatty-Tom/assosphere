<?php

namespace App\Support;

use App\Models\ProjectEdition;
use App\Models\StockAssignment;
use App\Models\StockLot;
use Hiker\Components\Card\Card;
use Hiker\Components\Grid\Area;
use Hiker\Components\Grid\Grid;
use Hiker\Components\Text\Text;
use Hiker\Components\VStack\VStack;
use Illuminate\Database\Eloquent\Model;

trait HasProjectEdition
{
    protected function getResourceWithRelations(Model|null $model = null)
    {
        return ProjectEdition::with('project', 'stockAssignments')->findOrFail($model->id ?? $this->resource->id());
    }

    protected function getProjectEditionName(ProjectEdition $projectEdition): string
    {
        $project = $projectEdition->project;

        return $project->name . ' - ' . $projectEdition->date->format('d-m-Y');
    }

    protected function getStockData(StockLot $stockLot):array
    {
        $location = $stockLot->stockLocation()->first();
        $item = $stockLot->stockItem()->first();
        $category = $item->stockCategory()->first();
        $quantity = $stockLot->quantity;

        return [
            Grid::make()
                ->area('side', function (Area $area) {
                    $area->columns(1,3)->row(2);
                    $area->mobile()->columns(1, 12);
                })
                ->area('main', function (Area $area) {
                    $area->columns(4, 10)->row(2);
                    $area->mobile()->columns(1, 12);
                })

                ->main([
                    VStack::make()
                        ->components([
                            Text::make($item->name),
                            Text::make($quantity),
                            Text::make($location->name ?? null),
                        ])
                ])
                ->side([
                    Text::make($category->name),
                ])
        ];
    }

    protected function getProjectEditionStock(Model $projectEdition):array
    {
        $projectEdition = $this->getResourceWithRelations($projectEdition);

        $components = [];

        foreach ($projectEdition->stockAssignments as $stockAssignment) {
            $components[] = Card::make([''])
                ->components($this->getStockData($stockAssignment->stockLot))
                ->read((app(\App\Hiker\Resources\StockAssignments\StockAssignment::class)->setModel($stockAssignment)));
        }

        return $components;
    }
}

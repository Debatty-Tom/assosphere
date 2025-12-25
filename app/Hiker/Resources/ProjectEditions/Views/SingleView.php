<?php

namespace App\Hiker\Resources\ProjectEditions\Views;

use App\HasHumanDate;
use App\HasNote;
use App\Hiker\Resources\ProjectEditions\ProjectEdition;
use App\Hiker\Resources\Notes\Note;
use App\Models\StockAssignment;
use App\Models\ProjectEdition as ProjectEditionModel;
use Hiker\Components\Btn\Btn;
use Hiker\Components\Card\Card;
use Hiker\Components\Grid\Area;
use Hiker\Components\Grid\Grid;
use Hiker\Components\Header\Header;
use Hiker\Components\Layouts\Layout;
use Hiker\Components\ProductCard\ProductCard;
use Hiker\Components\Section\Section;
use Hiker\Components\Text\Text;
use Hiker\Components\VStack\VStack;
use Hiker\Nodes\ResourceTemplate;
use Hiker\Tracks\Trips\Trip;

class SingleView extends ResourceTemplate
{
    use HasNote, HasHumanDate;
    /**
     * Return the tab label
     */
    public function label(): string
    {
        $projectEdition = $this->getResourceWithRelations();
        return $projectEdition->project->name . ' - ' . $this->getDateHumanAttribute($this->resource->model());
    }

    protected function getResourceWithRelations()
    {
        return ProjectEditionModel::with('project', 'stockAssignments')->findOrFail($this->resource->id());
    }

    /**
     * Return the template's components
     */
    public function components(Trip $trip): array
    {
        $projectEdition = $trip->resource()->model();

        return [
            Layout::make()
                ->sidebar()
                ->header([
                    Header::make()
                        ->title($this->label())
                ])
                ->main([
                    Section::make('')
                        ->title('stock')
                        ->button(Btn::make()->label('Add'))
                        ->components($this->getProjectEditionStock())
                ])
                ->side([
                    Section::make('Notes')
                        ->components($this->getResourceNotes($projectEdition))
                        ->button(
                            Btn::make()->draft(new Note)->data(['project_edition_id' => $projectEdition->id])->label('New')
                        ),
                ])
        ];
    }

    protected function getProjectEditionStock():array
    {
        $projectEdition = $this->getResourceWithRelations();

        $components = [];

        foreach ($projectEdition->stockAssignments as $stockAssignment) {
            $components[] = Card::make([''])
                ->components($this->getStockData($stockAssignment))
                ->read((app(\App\Hiker\Resources\StockAssignments\StockAssignment::class)->setModel($stockAssignment)));
        }

        return $components;
    }

    protected function getStockData(StockAssignment $stockAssignment):array
    {
        $lot = $stockAssignment->stockLot()->first();
        $location = $lot->stockLocation()->first();
        $item = $lot->stockItem()->first();
        $category = $item->stockCategory()->first();
        $quantity = $lot->quantity;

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
                            Text::make($location->name),
                        ])
                ])
                ->side([
                    Text::make($category->name),
                ])
        ];
    }
}

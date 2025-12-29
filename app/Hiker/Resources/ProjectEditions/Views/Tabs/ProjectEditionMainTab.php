<?php

namespace App\Hiker\Resources\ProjectEditions\Views\Tabs;

use App\HasNote;
use App\HasOrganization;
use App\HasProjectEdition;
use App\HasTask;
use App\Hiker\Resources\Notes\Note;
use App\Hiker\Resources\ProjectEditions\ProjectEdition;
use App\Hiker\Resources\Tasks\Task;
use App\Models\StockAssignment;
use App\TaskType;
use Hiker\Components\Btn\Btn;
use Hiker\Components\Card\Card;
use Hiker\Components\Grid\Area;
use Hiker\Components\Grid\Grid;
use Hiker\Components\InnerTabs\InnerTab;
use Hiker\Components\Layouts\Layout;
use Hiker\Components\Section\Section;
use Hiker\Components\Tableview\ResourceTable;
use Hiker\Components\Text\Text;
use Hiker\Components\VStack\VStack;
use Hiker\Resource;
use Hiker\Tracks\Trips\Trip;
use Illuminate\Database\Eloquent\Model;

class ProjectEditionMainTab extends InnerTab
{
    use HasOrganization, HasNote, HasTask, HasProjectEdition;

    public function __construct()
    {
        parent::__construct('Project');

        $this->label('Dashboard');
    }

    /**
     * Return the template's components
     */
    public function components(Trip $trip): array
    {
        $projectEdition = $trip->resource()->model();

        return [
            Layout::make()
                ->fullwidth()
                ->sidebar()
                ->main($this->main($projectEdition))
                ->side($this->side($projectEdition))
        ];
    }

    protected function main(Model $projectEdition): array
    {
        return [
            Section::make('')
                ->title('stock')
                ->button(Btn::make()->label('Add'))
                ->components($this->getProjectEditionStock($projectEdition))
        ];
    }

    protected function side(Model $projectEdition): array
    {
        return [
            Section::make('Notes')
                ->components($this->getResourceNotes($projectEdition))
                ->button(
                    Btn::make()->draft(new Note)->data(['project_edition_id' => $projectEdition->id])->label('New')
                ),
            Section::make('Tasks')
                ->components($this->getResourceTasks($projectEdition, TaskType::ProjectEdition))
                ->button(
                    Btn::make()->draft(new Task)->data(['project_edition_id' => $projectEdition->id])->label('New')
                ),
        ];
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

    protected function getProjectEditionStock(Model $projectEdition):array
    {
        $projectEdition = $this->getResourceWithRelations($projectEdition);

        $components = [];

        foreach ($projectEdition->stockAssignments as $stockAssignment) {
            $components[] = Card::make([''])
                ->components($this->getStockData($stockAssignment))
                ->read((app(\App\Hiker\Resources\StockAssignments\StockAssignment::class)->setModel($stockAssignment)));
        }

        return $components;
    }
}

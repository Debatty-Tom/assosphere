<?php

namespace App\Hiker\Resources\ProjectEditions\Views\Tabs;

use App\Hiker\Resources\Notes\Note;
use App\Hiker\Resources\StockLots\Attributes\ItemName;
use App\Hiker\Resources\StockLots\StockLot;
use App\Hiker\Resources\Tasks\Task;
use App\Models\StockAssignment;
use App\Support\HasNote;
use App\Support\HasOrganization;
use App\Support\HasProjectEdition;
use App\Support\HasResourceTable;
use App\Support\HasTask;
use App\Support\LotFormType;
use App\Support\TaskType;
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
use Hiker\Tracks\Trips\Trip;
use Illuminate\Database\Eloquent\Model;

class ProjectEditionMainTab extends InnerTab
{
    use HasOrganization, HasNote, HasTask, HasProjectEdition, HasResourceTable;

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
                ->main($this->main($projectEdition, $trip))
                ->side($this->side($projectEdition))
        ];
    }

    protected function main(Model $projectEdition, Trip $trip): array
    {
        return [
            Section::make('')
                ->title('stock')
                ->button(Btn::make()
                    ->label('Add')
                    ->draft(new StockLot)
                    ->data([
                        'form_type' => LotFormType::ProjectEdition->value,
                        'project_edition_id' => $projectEdition->id,
                    ])
                )
                ->components([
                    ResourceTable::make(new StockLot)
                        ->setComponentId('index')
                        ->rowsQuery(function ($table) use ($trip) {
                        return $table->prepareResourceQuery()
                                ->join('stock_assignments', 'stock_assignments.stock_lot_id', '=', 'stock_lots.id')
                                ->where('stock_assignments.project_edition_id', $trip->resource()->id)
                                ->select('stock_lots.*');
                        })
                        ->keyBy($trip->resource()::newModel()->getKeyName())
                        ->cta($trip->resource()::hasRoadmap('draft'))
                        ->attribute(ItemName::instanciate())
                        ->addUrl($this->getDraftUrlFromResource(
                            new StockLot,
                            [
                                'form_type' => LotFormType::ProjectEdition->value,
                                'project_edition_id' => $projectEdition->id
                            ])
                        )
                        ->onAction('deleted_filter', [$this, 'setQuery'])
                        ->query('deleted_filter', [$this, 'deleted_filter'])
                        ->setQuery([
                            'deleted_filter' => request()->input('index-deleted_filter'),
                        ])
                ])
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
}

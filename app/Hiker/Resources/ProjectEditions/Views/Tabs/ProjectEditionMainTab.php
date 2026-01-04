<?php

namespace App\Hiker\Resources\ProjectEditions\Views\Tabs;

use App\Hiker\Resources\Notes\Note;
use App\Hiker\Resources\StockLots\StockLot;
use App\Hiker\Resources\Tasks\Task;
use App\Models\StockAssignment;
use App\Support\HasNote;
use App\Support\HasOrganization;
use App\Support\HasProjectEdition;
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
use Hiker\Components\Text\Text;
use Hiker\Components\VStack\VStack;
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
                ->button(Btn::make()
                    ->label('Add')
                    ->draft(new StockLot)
                    ->data([
                        'form_type' => LotFormType::ProjectEdition->value,
                        'project_edition_id' => $projectEdition->id,
                    ])
                )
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
}

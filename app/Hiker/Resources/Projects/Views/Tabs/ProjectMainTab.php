<?php

namespace App\Hiker\Resources\Projects\Views\Tabs;

use App\Hiker\Resources\Notes\Note;
use App\Hiker\Resources\ProjectEditions\ProjectEdition;
use App\Hiker\Resources\Tasks\Task;
use App\Support\HasNote;
use App\Support\HasOrganization;
use App\Support\HasResourceTable;
use App\Support\HasTask;
use Hiker\Components\Btn\Btn;
use Hiker\Components\InnerTabs\InnerTab;
use Hiker\Components\Layouts\Layout;
use Hiker\Components\Section\Section;
use Hiker\Components\Tableview\ResourceTable;
use Hiker\Tracks\Trips\Trip;
use Illuminate\Database\Eloquent\Model;

class ProjectMainTab extends InnerTab
{
    use HasOrganization, HasNote, HasTask, HasResourceTable;

    public function __construct()
    {
        parent::__construct('Project');

        $this->label(__('views.projects.main.label'));
    }

    /**
     * Return the template's components
     */
    public function components(Trip $trip): array
    {
        $project = $trip->resource()->model();

        $trip->baggage()->setAttribute('project_id', $project->id);

        return [
            Layout::make()
                ->fullwidth()
                ->sidebar()
                ->main($this->main($project))
                ->side($this->side($project))
        ];
    }

    protected function main(Model $project): array
    {
        return [
            Section::make('')
                ->title(__('views.projects.main.editions'))
                ->button(
                    Btn::make()->draft(new ProjectEdition)->data(['project_id' => $project->id])->label(__('utils.buttons.new'))
                )
                ->components([
                    ResourceTable::make(ProjectEdition::class, $project, 'projectEditions')
                        ->setComponentId('index')
                        ->cta(ProjectEdition::class::hasRoadmap('draft'))
                        ->addUrl($this->getDraftUrlFromResource(new ProjectEdition, ['project_id' => $project->id]))
                ])
        ];
    }

    protected function side(Model $project): array
    {
        return [
            Section::make(__('views.projects.main.notes'))
                ->components($this->getResourceNotes($project))
                ->button(
                    Btn::make()->draft(new Note)->data(['project_id' => $project->id])->label(__('utils.buttons.new'))
                ),
            Section::make(__('views.projects.main.tasks'))
                ->components($this->getResourceTasks($project))
                ->button(
                    Btn::make()->draft(new Task)->data(['project_id' => $project->id])->label(__('utils.buttons.new'))
                ),
        ];
    }
}

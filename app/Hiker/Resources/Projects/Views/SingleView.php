<?php

namespace App\Hiker\Resources\Projects\Views;

use App\HasNote;
use App\Hiker\Resources\Notes\Note;
use App\Hiker\Resources\ProjectEditions\ProjectEdition;
use Hiker\Components\Btn\Btn;
use Hiker\Components\Header\Header;
use Hiker\Components\Layouts\Layout;
use Hiker\Components\Section\Section;
use Hiker\Components\Tableview\ResourceTable;
use Hiker\Nodes\ResourceTemplate;
use Hiker\Components\Text\Text;
use Hiker\Tracks\Trips\Trip;

class SingleView extends ResourceTemplate
{
    use HasNote;
    /**
     * Return the tab label
     */
    public function label(): string
    {
        return $this->resource->model()->name;
    }

    /**
     * Return the template's components
     */
    public function components(Trip $trip): array
    {
        $project = $trip->resource()->model();

        return [
            Layout::make()
                ->sidebar()
                ->header([
                    Header::make()
                        ->title($project->name)
                ])
                ->main([
                    Section::make('')
                        ->title('Editions')
                        ->button(
                            Btn::make()->draft(new ProjectEdition)->data(['project_id' => $project->id])->label('New')
                        )
                        ->components([
                            ResourceTable::make(ProjectEdition::class, $this->resource->model(), 'projectEditions')
                                ->setComponentId('index')
                                ->cta(ProjectEdition::class::hasRoadmap('draft'))
                                ->addUrl(ProjectEdition::class)
                        ])
                ])
                ->side([
                    Section::make('Notes')
                        ->components($this->getResourceNotes($project))
                        ->button(
                            Btn::make()->draft(new Note)->data(['project_id' => $project->id])->label('New')
                        )
                ])
        ];
    }
}

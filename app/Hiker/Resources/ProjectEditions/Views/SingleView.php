<?php

namespace App\Hiker\Resources\ProjectEditions\Views;

use App\HasHumanDate;
use App\HasNote;
//use App\÷Hiker\Resources\ProjectEditions\ProjectEdition;
use App\Hiker\Resources\Notes\Note;
use Hiker\Components\Btn\Btn;
use Hiker\Components\Header\Header;
use Hiker\Components\Layouts\Layout;
use Hiker\Components\Section\Section;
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
        $projectEdition = \App\Models\ProjectEdition::with('project')->findOrFail($this->resource->id());
        return $projectEdition->project->name . ' - ' . $this->getDateHumanAttribute($this->resource->model());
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
                        ->title('Editions')
                        ->button(Btn::make()->label('New'))
                        ->components([

                        ])
                ])
                ->side([
                    Section::make('Notes')
                        ->components($this->getResourceNotes($projectEdition))
                        ->button(
                            Btn::make()->draft(new Note)->data(['project_edition_id' => $projectEdition->id])->label('New')
                        )
                ])
        ];
    }
}

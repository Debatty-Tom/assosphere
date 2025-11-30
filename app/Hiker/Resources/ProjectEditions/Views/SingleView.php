<?php

namespace App\Hiker\Resources\ProjectEditions\Views;

use App\HasNote;
use App\Hiker\Resources\ProjectEditions\ProjectEdition;
use Hiker\Components\Btn\Btn;
use Hiker\Components\Header\Header;
use Hiker\Components\Layouts\Layout;
use Hiker\Components\Section\Section;
use Hiker\Components\Tableview\ResourceTable;
use Hiker\Components\Text\Text;
use Hiker\Nodes\ResourceTemplate;
use Hiker\Tracks\Trips\Trip;

class SingleView extends ResourceTemplate
{
    use HasNote;
    /**
     * Return the tab label
     */
    public function label(): string
    {
        return $this->resource->model()->date;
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
                ])
        ];
    }
}

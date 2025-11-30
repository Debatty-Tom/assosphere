<?php

namespace App\Hiker\Resources\Notes\Views;

use Hiker\Components\Btn\Btn;
use Hiker\Components\Header\Header;
use Hiker\Components\Layouts\Layout;
use Hiker\Components\Section\Section;
use Hiker\Components\Text\Text;
use Hiker\Nodes\ResourceTemplate;
use Hiker\Tracks\Trips\Trip;
use function Laravel\Prompts\text;

class SingleView extends ResourceTemplate
{
    /**
     * Return the tab label
     */
    public function label(): string
    {
        return $this->resource->model()->title;
    }

    /**
     * Return the template's components
     */
    public function components(Trip $trip): array
    {
        $note = $trip->resource()->model();

        return [
            Layout::make()
                ->sidebar()
                ->header([
                    Header::make()
                        ->title($this->label())
                ])
                ->main([
                    Text::make($note->note),
                ])
                ->side([
                    Section::make('Author')
                        ->components([
                            Text::make($note->author),
                        ])
                ])
        ];
    }
}

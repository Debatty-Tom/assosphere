<?php

namespace App\Hiker\Resources\Organizations\Views;

use Hiker\Components\Btn\Btn;
use Hiker\Components\Header\Header;
use Hiker\Components\Layouts\Layout;
use Hiker\Components\Section\Section;
use Hiker\Components\Text\Text;
use Hiker\Nodes\ResourceTemplate;
use Hiker\Tracks\Trips\Trip;

class SingleView extends ResourceTemplate
{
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
        $organization = $trip->resource()->model();

        return [
            Layout::make()
                ->sidebar()
                ->header([
                    Header::make()
                        ->title($organization->name)
                ])
                ->main([
                    Section::make('Article content')
                        ->components([
                            Text::make($organization->description)
                        ])
                ])
                ->side([
                    Section::make('Meta data')
                        ->components([
                            Text::make($organization->created_at->format('d/m/Y H:i'))->label('Created at'),
                            Text::make($organization->updated_at->format('d/m/Y H:i'))->label('Updated at')
                        ])
                ])
        ];
    }
}

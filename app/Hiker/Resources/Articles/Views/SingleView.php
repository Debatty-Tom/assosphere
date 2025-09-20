<?php

namespace App\Hiker\Resources\Articles\Views;

use Hiker\Components\Header\Header;
use Hiker\Components\Layouts\Layout;
use Hiker\Components\Layouts\SimpleLayout;
use Hiker\Components\Section\Section;
use Hiker\Nodes\ResourceTemplate;
use Hiker\Tracks\Trips\Trip;
use Hiker\Components\Text\Text;
use Hiker\Components\Btn\Btn;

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
     *
     * @param \Hiker\Tracks\Trips\Trip $trip
     * @return array
     */
    public function components(Trip $trip)
    {
        $article = $trip->resource()->model();

        return [
            Layout::make()
            ->sidebar()
            ->header([
                Header::make()
                    ->title($article->title)
                    ->actions([
                        Btn::make()
                            ->label('Edit')
                            ->icon('pencil')
                            ->flow($trip->resource(), 'edit')
                    ]),
            ])
            ->main([
                Section::make('Article content')
                    ->components([
                        Text::make($article->content)                
                    ])
            ])
            ->side([
                Section::make('Meta data')
                ->components([
                    Text::make($article->created_at->format('d/m/Y H:i'))->label('Created at'),
                    Text::make($article->updated_at->format('d/m/Y H:i'))->label('Updated at')
                ])
            ])
        ];
    }

}

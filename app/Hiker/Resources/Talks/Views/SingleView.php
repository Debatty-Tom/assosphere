<?php

namespace App\Hiker\Resources\Talks\Views;

use Hiker\Components\Header\Header;
use Hiker\Nodes\ResourceTemplate;
use Hiker\Tracks\Trips\Trip;
use Hiker\Components\Text\Text;
use Illuminate\Support\Facades\Storage;
use Hiker\Components\Btn\Btn;
use Hiker\Components\Layouts\SidebarLayout;
use Hiker\Components\Section\Section;
use Hiker\Components\DataList\DataList;
use Hiker\Components\Media\Media;
use Hiker\Components\Layouts\Layout;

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
        $talk = $trip->resource()->model();

        return [
            Layout::make([
                Header::make()
                    ->title($talk->name)
                    ->actions([
                        Btn::make()
                            ->flow($this->resource, 'edit')
                            ->icon('pencil')
                    ]),
                Layout::make()
                    ->sidebar()
                    ->main([
                        Section::make('About the talk')
                            ->components([
                                DataList::make()
                                    ->row('Starts at', $talk->starts_at->format('M j Y, h:i A'))
                                    ->row('Ends at', $talk->ends_at->format('M j Y, h:i A'))
                                    ->row('Duration', $talk->ends_at->diff($talk->starts_at))
                                    ->row('Description', $talk->description)
                                    ->row('Notes', $talk->notes)
                            ])
                    ])
                    ->side([
                        Section::make('Speaker')
                            ->components([
                                Media::make()
                                    ->image(Storage::url($talk->speaker->picture))
                                    ->title($talk->speaker->name)
                                    ->subtitle($talk->speaker->bio),
                                Text::make($talk->speaker->phone)
                                    ->label('Phone'),
                                Text::make($talk->speaker->email)
                                    ->label('E-mail'),
                                Text::make($talk->speaker->url)
                                    ->label('URL'),
                            ])
                    ])
            ])
        ];
    }

}

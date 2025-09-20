<?php

namespace App\Hiker\Resources\Speakers\Views;

use Hiker\Components\Header\Header;
use Hiker\Nodes\ResourceTemplate;
use Illuminate\Support\Facades\Storage;
use Hiker\Tracks\Trips\Trip;
use App\Models\Speaker;
use Hiker\Components\Btn\Btn;
use Hiker\Components\Section\Section;
use Hiker\Components\Text\Text;
use Hiker\Components\Btn\Modifiers\BtnSize;
use Hiker\Components\DataList\DataList;
use Hiker\Components\Grid\Grid;
use Hiker\Components\Grid\Area;
use Hiker\Components\Layouts\SidebarLayout;
use Hiker\Components\Layouts\Layout;
use Hiker\Components\Card\Card;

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
        $speaker = $this->resource->model();

        return [
            Layout::make([
                Header::make()
                    ->title($speaker->name)
                    ->image(Storage::url($speaker->picture))
                    ->extras([
                        Text::make('From '.$speaker->origin)
                    ])
                    ->actions([
                        Btn::make()
                            ->label('Edit')
                            ->icon('pencil')
                            ->flow($trip->resource(), 'edit')
                    ]),
                Section::make('About')
                    ->components([
                        DataList::make()
                            ->row('Bio', $speaker->bio)
                            ->row('URL', $speaker->url ?? 'No URL')
                            ->row('Origin', $speaker->origin)
                            ->row('Timezone', $speaker->timezone.' (currently '.now()->setTimezone($speaker->timezone)->format('l h:i A').')'),
                        
                    ]),
                Section::make('Contact')
                    ->components([
                        DataList::make()
                            ->row('Phone', $speaker->phone)
                            ->row('E-mail', $speaker->email)
                    ])
            ])
        ];
    }

}

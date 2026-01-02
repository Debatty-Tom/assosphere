<?php

namespace App\Hiker\Resources\Projects\Views;

use App\HasActions;
use App\HasNote;
use App\HasTask;
use Hiker\Components\Btn\Btn;
use Hiker\Components\Header\Header;
use Hiker\Components\Layouts\Layout;
use Hiker\Components\Layouts\TabbedLayout;
use Hiker\Components\Text\Text;
use Hiker\Nodes\Views\TabbedResourceView;
use Hiker\Tracks\Trips\Trip;

class SingleView extends TabbedResourceView
{
    use HasActions;
    /**
     * Return the tab label
     */
    public function label(): string
    {
        return $this->resource->name;
    }

    public function components(Trip $trip)
    {
        return [
            Layout::make()
                ->fullwidth()
                ->main([
                    ...$this->getHeader($trip),
                    TabbedLayout::make()
                        ->tabs($this->getLayoutTabs())
                ])
        ];
    }

    public function getHeader(Trip $trip): array
    {
        return [
            Header::make()->title($this->label())
                ->extras([Text::make($trip->resource()->description)])
                ->actions($this->getActions($trip, true)),
        ];
    }

    /**
     * Return the template's body tabs.
     *
     * @return array
     */
    public function tabs()
    {
        return [
            Tabs\ProjectMainTab::class,
            Tabs\ProjectTaskIndexTab::class,
            Tabs\ProjectNotesIndexTab::class,
        ];
    }

    public function header()
    {
        // TODO: Implement header() method.
    }
}

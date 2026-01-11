<?php

namespace App\Hiker\Resources\ProjectEditions\Views;

use App\Support\HasActions;
use App\Support\HasHumanDate;
use App\Support\HasProjectEdition;
use Hiker\Components\Btn\Btn;
use Hiker\Components\Header\Header;
use Hiker\Components\Layouts\Layout;
use Hiker\Components\Layouts\TabbedLayout;
use Hiker\Components\Text\Text;
use Hiker\Nodes\Views\TabbedResourceView;
use Hiker\Tracks\Trips\Trip;

class SingleView extends TabbedResourceView
{
    use HasHumanDate, HasProjectEdition, HasActions;
    /**
     * Return the tab label
     */
    public function label(): string
    {
        $projectEdition = $this->getResourceWithRelations();
        return $projectEdition->project->name . ' - ' . $this->getDateHumanAttribute($this->resource->model());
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
                ->actions($this->getActions($trip)),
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
            Tabs\ProjectEditionMainTab::class,
            Tabs\ProjectEditionTaskIndexTab::class,
            Tabs\ProjectEditionNotesIndexTab::class,
        ];
    }

    public function header()
    {}
}

<?php

namespace App\Hiker\Resources\ProjectEditions\Views;

use App\HasHumanDate;
use App\HasProjectEdition;
use Hiker\Components\Header\Header;
use Hiker\Nodes\Views\TabbedResourceView;

class SingleView extends TabbedResourceView
{
    use HasHumanDate, HasProjectEdition;
    /**
     * Return the tab label
     */
    public function label(): string
    {
        $projectEdition = $this->getResourceWithRelations();
        return $projectEdition->project->name . ' - ' . $this->getDateHumanAttribute($this->resource->model());
    }

    public function header(): array
    {
        return [
            Header::make()->title($this->label()),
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
}

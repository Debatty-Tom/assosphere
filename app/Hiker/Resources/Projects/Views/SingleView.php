<?php

namespace App\Hiker\Resources\Projects\Views;

use App\HasNote;
use App\HasTask;
use Hiker\Components\Header\Header;
use Hiker\Nodes\Views\TabbedResourceView;

class SingleView extends TabbedResourceView
{
    /**
     * Return the tab label
     */
    public function label(): string
    {
        return $this->resource->name;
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

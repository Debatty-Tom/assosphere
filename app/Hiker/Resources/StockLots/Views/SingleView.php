<?php

namespace App\Hiker\Resources\StockLots\Views;

use App\Support\HasActions;
use Hiker\Components\Header\Header;
use Hiker\Components\Layouts\Layout;
use Hiker\Components\Section\Section;
use Hiker\Nodes\ResourceTemplate;
use Hiker\Tracks\Trips\Trip;

class SingleView extends ResourceTemplate
{
    use HasActions;
    /**
     * Return the tab label
     */
    public function label(): string
    {
        return $this->resource->stockItem->name ?? 'test';
    }

    /**
     * Return the template's components
     */
    public function components(Trip $trip): array
    {
        return [
            Layout::make(array_merge($this->header($trip),$this->main($trip)))
        ];
    }

    protected function header(Trip $trip): array
    {
        return [
            Header::make()
                ->title($this->label())
                ->actions($this->getActions($trip)),
        ];
    }

    protected function main(Trip $trip): array
    {
        $components = [];

        $components[] = Section::make('Linked resource')
            ->components([
            ]);

        return $components;
    }
}

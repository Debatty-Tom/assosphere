<?php

namespace App\Hiker\Resources\StockItems\Views;

use Hiker\Components\Header\Header;
use Hiker\Components\Layouts\Layout;
use Hiker\Nodes\ResourceTemplate;
use Hiker\Tracks\Trips\Trip;

class singleView extends ResourceTemplate
{
    /**
     * Return the tab label
     */
    public function label(): string
    {
        return 'Stock Item';
    }

    /**
     * Return the template's components
     */
    public function components(Trip $trip): array
    {
        $item = $trip->resource()->model()->load('stockCategory');
        return [
            Layout::make()
                ->sidebar()
                ->header([
                    Header::make()
                        ->title($item->name)
                ])
        ];
    }
}

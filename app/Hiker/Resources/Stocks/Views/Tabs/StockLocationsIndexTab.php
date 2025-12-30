<?php

namespace App\Hiker\Resources\Stocks\Views\Tabs;

use App\HasOrganization;
use App\Hiker\Resources\Notes\Note;
use App\Hiker\Resources\StockCategories\StockCategory;
use App\Hiker\Resources\StockLocations\StockLocation;
use Hiker\Components\InnerTabs\InnerTab;
use Hiker\Components\Tableview\ResourceTable;
use Hiker\Tracks\Trips\Trip;

class StockLocationsIndexTab extends InnerTab
{
    use HasOrganization;

    /**
     * Create a new InnerTab instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct('stock-location');

        $this->label('Locations');
    }

    public function components(Trip $trip)
    {
        return [
            ResourceTable::make(new StockLocation)
                ->setComponentId('index')
                ->cta(StockLocation::class::hasRoadmap('draft'))
                ->addUrl(StockLocation::class)
        ];
    }
}

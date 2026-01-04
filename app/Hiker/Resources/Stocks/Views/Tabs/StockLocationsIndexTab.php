<?php

namespace App\Hiker\Resources\Stocks\Views\Tabs;

use App\HasOrganization;
use App\HasResourceTable;
use App\Hiker\Resources\Notes\Note;
use App\Hiker\Resources\StockCategories\StockCategory;
use App\Hiker\Resources\StockItems\StockItem;
use App\Hiker\Resources\StockLocations\StockLocation;
use App\Hiker\Resources\Stocks\Stock;
use Hiker\Components\Btn\Btn;
use Hiker\Components\Btn\Modifiers\BtnSize;
use Hiker\Components\InnerTabs\InnerTab;
use Hiker\Components\Section\Section;
use Hiker\Components\Tableview\ResourceTable;
use Hiker\Tracks\Trips\Trip;

class StockLocationsIndexTab extends InnerTab
{
    use HasOrganization, HasResourceTable;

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
            Section::make($this->label)
                ->button(
                    Btn::make()
                        ->flow(new Stock, 'stockLocationDraft')
                        ->label('New item')
                        ->icon('plus')
                        ->size(BtnSize::Small))
                ->components([
                    ResourceTable::make(new StockLocation)
                        ->setComponentId('index')
                        ->cta(StockLocation::class::hasRoadmap('draft'))
                        ->addUrl($this->getDraftUrlFromResource(new StockLocation))
                        ->paginate(10),
                ])

        ];
    }
}

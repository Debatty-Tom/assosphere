<?php

namespace App\Hiker\Resources\Stocks\Views\Tabs;

use App\Hiker\Resources\StockLocations\StockLocation;
use App\Hiker\Resources\Stocks\Stock;
use App\Support\HasOrganization;
use App\Support\HasResourceTable;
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

        $this->label( __('views.stock.locations.label'));
    }

    public function components(Trip $trip)
    {
        return [
            Section::make($this->label)
                ->button(
                    Btn::make()
                        ->flow(new Stock, 'stockLocationDraft')
                        ->label(__('utils.buttons.new'))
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

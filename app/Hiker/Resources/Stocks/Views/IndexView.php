<?php

namespace App\Hiker\Resources\Stocks\Views;

use Hiker\Components\Btn\Btn;
use Hiker\Components\Header\Header;
use Hiker\Components\Layouts\Layout;
use Hiker\Components\Layouts\TabbedLayout;
use Hiker\Components\Text\Text;
use Hiker\Nodes\Views\TabbedResourceView;
use Hiker\Resource;
use Hiker\Tracks\Trips\Trip;

class IndexView extends TabbedResourceView
{
    /**
     * Return the tab label
     */
    public function label(): string
    {
        return  __('views.stock.label');
    }

    public function components(Trip $trip)
    {
        return [
            Layout::make()
                ->fullwidth()
                ->main([
                    TabbedLayout::make()
                        ->header($this->header())
                        ->tabs($this->getLayoutTabs())
                ])
        ];
    }

    public function header(): array
    {
        return [
            Header::make()->title($this->label())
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
            Tabs\StockDashboardTab::class,
            Tabs\StockItemsIndexTab::class,
            Tabs\StockCategoriesIndexTab::class,
            Tabs\StockLocationsIndexTab::class,
        ];
    }
}

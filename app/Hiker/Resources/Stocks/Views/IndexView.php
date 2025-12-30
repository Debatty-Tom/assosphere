<?php

namespace App\Hiker\Resources\Stocks\Views;

use Hiker\Components\Header\Header;
use Hiker\Nodes\Views\TabbedResourceView;

class IndexView extends TabbedResourceView
{
    /**
     * Return the tab label
     */
    public function label(): string
    {
        return 'Stock';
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
            Tabs\StockDashboardTab::class,
            Tabs\StockItemsIndexTab::class,
            Tabs\StockCategoriesIndexTab::class,
            Tabs\StockLocationsIndexTab::class,
        ];
    }
}

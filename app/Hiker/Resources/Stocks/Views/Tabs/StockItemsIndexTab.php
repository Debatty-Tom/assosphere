<?php

namespace App\Hiker\Resources\Stocks\Views\Tabs;

use App\HasOrganization;
use App\Hiker\Resources\StockItems\StockItem;
use App\Hiker\Resources\Tasks\Task;
use Hiker\Components\InnerTabs\InnerTab;
use Hiker\Components\Tableview\ResourceTable;
use Hiker\Tracks\Trips\Trip;

class StockItemsIndexTab extends InnerTab
{
    use HasOrganization;

    /**
     * Create a new InnerTab instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct('stock-items');

        $this->label('Items');
    }

    public function components(Trip $trip)
    {
        return [
            ResourceTable::make(new StockItem)
                ->setComponentId('index')
                ->cta(StockItem::class::hasRoadmap('draft'))
                ->addUrl(StockItem::class)
        ];
    }
}

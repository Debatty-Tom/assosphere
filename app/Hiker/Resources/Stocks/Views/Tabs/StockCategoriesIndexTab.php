<?php

namespace App\Hiker\Resources\Stocks\Views\Tabs;

use App\HasOrganization;
use App\Hiker\Resources\Notes\Note;
use App\Hiker\Resources\StockCategories\StockCategory;
use Hiker\Components\InnerTabs\InnerTab;
use Hiker\Components\Tableview\ResourceTable;
use Hiker\Tracks\Trips\Trip;

class StockCategoriesIndexTab extends InnerTab
{
    use HasOrganization;

    /**
     * Create a new InnerTab instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct('stock-category');

        $this->label('Categories');
    }

    public function components(Trip $trip)
    {
        return [
            ResourceTable::make(new StockCategory)
                ->setComponentId('index')
                ->cta(StockCategory::class::hasRoadmap('draft'))
                ->addUrl(StockCategory::class)
        ];
    }
}

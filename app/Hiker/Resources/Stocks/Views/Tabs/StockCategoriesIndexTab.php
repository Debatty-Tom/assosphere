<?php

namespace App\Hiker\Resources\Stocks\Views\Tabs;

use App\Hiker\Resources\StockCategories\StockCategory;
use App\Hiker\Resources\Stocks\Stock;
use App\Support\HasOrganization;
use App\Support\HasResourceTable;
use Hiker\Components\Btn\Btn;
use Hiker\Components\Btn\Modifiers\BtnSize;
use Hiker\Components\InnerTabs\InnerTab;
use Hiker\Components\Section\Section;
use Hiker\Components\Tableview\ResourceTable;
use Hiker\Tracks\Trips\Trip;

class StockCategoriesIndexTab extends InnerTab
{
    use HasOrganization, HasResourceTable;

    /**
     * Create a new InnerTab instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct('stock-category');

        $this->label( __('views.stock.categories.label'));
    }

    public function components(Trip $trip)
    {
        return [
            Section::make($this->label)
                ->button(
                    Btn::make()
                        ->flow(new Stock, 'stockCategoryDraft')
                        ->label(__('utils.buttons.new'))
                        ->icon('plus')
                        ->size(BtnSize::Small))
                ->components([
                    ResourceTable::make(new StockCategory)
                        ->setComponentId('index')
                        ->cta(StockCategory::class::hasRoadmap('draft'))
                        ->addUrl($this->getDraftUrlFromResource(new StockCategory))
                        ->paginate(10),
                ])
        ];
    }
}

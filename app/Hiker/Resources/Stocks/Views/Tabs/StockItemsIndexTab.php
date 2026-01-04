<?php

namespace App\Hiker\Resources\Stocks\Views\Tabs;

use App\HasOrganization;
use App\HasResourceTable;
use App\Hiker\Resources\StockItems\StockItem;
use App\Hiker\Resources\Stocks\Stock;
use Hiker\Components\Btn\Btn;
use Hiker\Components\Btn\Modifiers\BtnSize;
use Hiker\Components\HStack\HStack;
use Hiker\Components\InnerTabs\InnerTab;
use Hiker\Components\Section\Section;
use Hiker\Components\Tableview\ResourceTable;
use Hiker\Components\Text\Text;
use Hiker\Tracks\Trips\Trip;

class StockItemsIndexTab extends InnerTab
{
    use HasOrganization, HasResourceTable;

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
            Section::make($this->label)
                ->button(
                    Btn::make()
                        ->flow(new Stock, 'stockItemDraft')
                        ->label('New item')
                        ->icon('plus')
                        ->size(BtnSize::Small))
                ->components([
                    ResourceTable::make(new StockItem)
                        ->setComponentId('index')
                        ->cta(StockItem::class::hasRoadmap('draft'))
                        ->addUrl($this->getDraftUrlFromResource(new StockItem))
                        ->paginate(10),
                ])
        ];
    }
}

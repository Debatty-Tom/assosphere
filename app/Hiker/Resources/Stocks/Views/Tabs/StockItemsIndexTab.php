<?php

namespace App\Hiker\Resources\Stocks\Views\Tabs;

use App\Hiker\Resources\StockItems\StockItem;
use App\Hiker\Resources\StockLots\Attributes\Availability;
use App\Hiker\Resources\Stocks\Stock;
use App\Support\HasOrganization;
use App\Support\HasResourceTable;
use Hiker\Components\Btn\Btn;
use Hiker\Components\Btn\Modifiers\BtnSize;
use Hiker\Components\Fields\Filters\Filters;
use Hiker\Components\Fields\Select\Select;
use Hiker\Components\InnerTabs\InnerTab;
use Hiker\Components\Section\Section;
use Hiker\Components\Tableview\ResourceTable;
use Hiker\Components\ViewActions\ViewActions;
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

        $this->label(__('views.stock.items.label'));
    }

    public function components(Trip $trip)
    {
        return [
            Section::make($this->label)
                ->button(
                    Btn::make()
                        ->flow(new Stock, 'stockItemDraft')
                        ->label(__('utils.buttons.new'))
                        ->icon('plus')
                        ->size(BtnSize::Small))
                ->components([
                    ResourceTable::make(new StockItem)
                        ->setComponentId('items')
                        ->cta(StockItem::class::hasRoadmap('draft'))
                        ->addUrl($this->getDraftUrlFromResource(new StockItem))
                        ->onAction('filter', [$this, 'onFilter'])
                        ->query('filter', [$this, 'filterQuery'])
                        ->setQuery(['filter' => request()->get('pages-filter')])
                        ->paginate(10),
                ])
        ];
    }

    protected function filter(): ViewActions
    {
        return ViewActions::make()
            ->for('items')
            ->action(
                'filter',
                Select::make()
                    ->options(array_merge(['all' => 'Toutes les catégories', $this->getOrganizationStockCategories()]))->default('all')
            );
    }

    public function onFilter($data, $action)
    {
        $action->component()->setQuery($data);
    }

    public function filterQuery($query, $value)
    {
        if ($value === 'all') {
            return;
        }
        $query->where('site', $value);
    }
}

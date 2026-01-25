<?php

namespace App\Hiker\Resources\StockItems\Views;

use App\Hiker\Resources\StockLots\Attributes\Availability;
use App\Hiker\Resources\StockLots\StockLot;
use App\Support\HasActions;
use App\Support\HasAlert;
use App\Support\HasResourceTable;
use Hiker\Components\Badge\Badge;
use Hiker\Components\Btn\Btn;
use Hiker\Components\Header\Header;
use Hiker\Components\HStack\HStack;
use Hiker\Components\Layouts\Layout;
use Hiker\Components\Section\Section;
use Hiker\Components\Tableview\ResourceTable;
use Hiker\Components\Text\Text;
use Hiker\Components\VStack\VStack;
use Hiker\Nodes\ResourceTemplate;
use Hiker\Tracks\Trips\Trip;

class SingleView extends ResourceTemplate
{
    use HasActions, HasResourceTable, HasAlert;

    /**
     * Return the tab label
     */
    public function label(): string
    {
        return $this->resource->model()->name;
    }

    /**
     * Return the template's components
     */
    public function components(Trip $trip): array
    {
        return [
            Layout::make()
                ->fullWidth()
                ->sidebar()
                ->header($this->getHeader($trip))
                ->main($this->getMain($trip))
                ->side($this->getSide($trip))
        ];
    }

    protected function getHeader(Trip $trip): array
    {
        return [
            Header::make()
                ->title($this->label())
                ->actions($this->getActions($trip, $this->hasLots($trip)))
        ];
    }

    protected function hasLots(Trip $trip): bool
    {
        return count($trip->resource()->stockLots) > 0;
    }

    protected function getMain(Trip $trip): array
    {
        return [
            Section::make(__('views.stock_items.lots'))
                ->button(Btn::make()->label(__('utils.buttons.new'))->draft(new StockLot)->data(['item_id' => $trip->resource()->id()]))
                ->components([
                    ResourceTable::make(new StockLot)
                        ->setComponentId('index')
                        ->rowsQuery(function ($table) use ($trip) {
                            return $table->prepareResourceQuery()
                                ->where('stock_item_id', $trip->resource()->id);
                        })
                        ->keyBy($trip->resource()::newModel()->getKeyName())
                        ->cta($trip->resource()::hasRoadmap('draft'))
                        ->addUrl($this->getDraftUrlFromResource(new StockLot, ['item_id' => $trip->resource()->id()]))
                        ->attribute(Availability::instanciate())
                        ->onAction('deleted_filter', [$this, 'setQuery'])
                        ->query('deleted_filter', [$this, 'deleted_filter'])
                        ->setQuery([
                            'deleted_filter' => request()->input('index-deleted_filter'),
                        ])
                ])
        ];
    }

    protected function getSide(Trip $trip): array
    {
        return [
            $this->getItemDataSection($trip),
            $this->getAlertsSection($trip),
        ];
    }

    protected function getItemCount(Trip $trip): int
    {
        $count = 0;

        foreach ($trip->resource()->model()->stockLots as $stockLot) {
            $count += $stockLot->quantity;
        }

        return $count;
    }

    protected function getItemDataSection(Trip $trip): Section
    {
        return Section::make(__('views.stock_items.item.title'))
            ->components([
                HStack::make([
                    Text::make(__('views.stock_items.item.category')),
                    Badge::make()
                        ->label($trip->resource()->model()->stockCategory->name ?? null)
                        ->modifiers([$trip->resource()->model()->stockCategory->color->value, 'pill'])
                ])->align('center'),
                HStack::make([
                    Text::make(__('views.stock_items.item.name')),
                    Text::make($trip->resource()->model()->name),
                ])->align('center'),
                HStack::make([
                    Text::make(__('views.stock_items.item.count')),
                    Text::make($this->getItemCount($trip)),
                ])
            ]);
    }

    protected function getAlertsSection(Trip $trip): Section
    {
        return Section::make(__('views.stock_items.item.alerts'))
            ->components($this->getAlerts($trip));
    }

    protected function getAlerts(Trip $trip): array
    {
        $cards = [];

        $itemsAlerts = $trip->resource()->stockAlerts;

        $lotsAlerts = $trip->resource()->stockLots
            ->flatMap(fn ($lot) => $lot->stockAlerts);

        $stockAlerts = $itemsAlerts->merge($lotsAlerts);

        foreach ($stockAlerts as $alert) {
            $cards[] = $this->alertCard($alert, true);
        }

        return [
            VStack::make($cards)->css(['gap' => '20px'])
        ];
    }
}

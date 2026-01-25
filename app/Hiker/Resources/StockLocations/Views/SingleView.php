<?php

namespace App\Hiker\Resources\StockLocations\Views;

use App\Hiker\Resources\StockLots\Attributes\Availability;
use App\Hiker\Resources\StockLots\Attributes\ItemName;
use App\Hiker\Resources\StockLots\StockLot;
use App\Support\HasActions;
use App\Support\HasResourceTable;
use App\Support\LotFormType;
use Hiker\Components\Btn\Btn;
use Hiker\Components\Header\Header;
use Hiker\Components\HStack\HStack;
use Hiker\Components\Layouts\Layout;
use Hiker\Components\Section\Section;
use Hiker\Components\Tableview\ResourceTable;
use Hiker\Components\Text\Text;
use Hiker\Nodes\ResourceTemplate;
use Hiker\Tracks\Trips\Trip;

class SingleView extends ResourceTemplate
{
    use HasActions, HasResourceTable;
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
                ->sideBar()
                ->header([
                    Header::make()
                        ->title($this->label())
                        ->extras([
                            Text::make($trip->resource()->address)
                        ])
                        ->actions($this->getActions($trip))
                ])
                ->main($this->getMain($trip))
                ->side($this->getSide($trip))
        ];
    }

    protected function getMain(Trip $trip): array
    {
        return [
            Section::make(__('views.stock_locations.lots'))
                ->button(Btn::make()->label(__('utils.buttons.new'))->draft(new StockLot)->data(['location_id' => $trip->resource()->id(), 'form_type' => LotFormType::Other->value,]))
                ->components([
                    ResourceTable::make(new StockLot)
                        ->setComponentId('index')
                        ->rowsQuery(function ($table) use ($trip) {
                            return $table->prepareResourceQuery()
                                ->where('stock_location_id', $trip->resource()->id);
                        })
                        ->keyBy($trip->resource()::newModel()->getKeyName())
                        ->cta($trip->resource()::hasRoadmap('draft'))
                        ->attribute(ItemName::instanciate())
                        ->attribute(Availability::instanciate())
                        ->addUrl($this->getDraftUrlFromResource(new StockLot, ['location_id' => $trip->resource()->id(), 'form_type' => LotFormType::Other->value,]))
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
            Section::make(__('views.stock_locations.data.title'))
                ->components([
                    HStack::make([
                        Text::make(__('views.stock_locations.data.name')),
                        Text::make($trip->resource()->name),
                    ])->align('center'),
                    HStack::make([
                        Text::make(__('views.stock_locations.data.address')),
                        Text::make($trip->resource()->address),
                    ])->align('center'),
                ])
        ];
    }
}

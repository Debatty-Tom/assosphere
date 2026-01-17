<?php

namespace App\Hiker\Resources\StockCategories\Views;

use App\Hiker\Resources\StockItems\StockItem;
use App\Support\HasActions;
use App\Support\HasResourceTable;
use Hiker\Components\Badge\Badge;
use Hiker\Components\Btn\Btn;
use Hiker\Components\Header\Header;
use Hiker\Components\HStack\HStack;
use Hiker\Components\Icon\Icon;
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
                        ->actions($this->getActions($trip, params: ['expiration_date' => $trip->resource()->expiration_date])),
                ])
                ->main($this->getMain($trip))
                ->side($this->getSide($trip))
        ];
    }

    protected function getMain(Trip $trip): array
    {
        $resource = $trip->resource();
        return [
            Section::make(__('views.stock_categories.items'))
                ->button(Btn::make()->label('Add item')->draft(new StockItem)->data(['category' => $trip->resource()->id()]))
                ->components([
                    ResourceTable::make(new StockItem)
                        ->setComponentId('index')
                        ->keyBy($trip->resource()::newModel()->getKeyName())
                        ->rowsQuery(function ($table) use ($resource) {
                            return $table->prepareResourceQuery()
                                ->where('stock_category_id', $resource->id);
                        })
                        ->cta($trip->resource()::hasRoadmap('draft'))
                        ->addUrl($this->getDraftUrlFromResource(new StockItem))
                        ->onAction('deleted_filter', [$this, 'setQuery'])
                        ->query('deleted_filter', [$this, 'deleted_filter'])
                        ->setQuery([
                            'deleted_filter' => request()->input('index-deleted_filter'),
                        ]),
            ])
        ];
    }

    protected function getSide(Trip $trip): array
    {
        return [
            Section::make(__('views.stock_categories.category.title'))
                ->components([
                    HStack::make([
                        Text::make(__('views.stock_categories.category.name')),
                        Text::make($trip->resource()->name),
                    ])->align('center'),
                    HStack::make([
                        Text::make(__('views.stock_categories.category.color')),
                        Badge::make()
                            ->label($trip->resource()->color->value ?? null)
                            ->modifiers([$trip->resource()->color->value, 'pill'])
                    ])->align('center'),
                    HStack::make([
                        Text::make(__('views.stock_categories.category.expire')),
                        $trip->resource()->expiration_date
                            ? Icon::make('checkmark')
                            : Icon::make('close')
                    ])->align('center'),
                ])
        ];
    }
}

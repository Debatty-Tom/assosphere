<?php

namespace App\Support;

use App\Models\StockItem;
use Hiker\Components\Fields\Datepicker\Datepicker;
use Hiker\Components\Fields\Number\Number;
use Hiker\Components\Fields\Select\Select;
use Hiker\Tracks\Baggage;

trait HasItem
{
    use HasOrganization;

    protected function getItemField(Baggage $bag)
    {
        if ($bag->item_id) {
            return '';
        }

        return Select::make(__('utils.items_select.title'), 'item_id')
            ->placeholder(__('utils.items_select.placeholder'))
            ->options($this->getItems())
            ->rules(['required']);
    }

    protected function getItems(): array
    {
        $items = [];

        foreach ($this->getCurrentOrganization()->stockItems as $item) {
            $items[$item->id] = $item->name;
        }

        return $items;
    }

    protected function getLocations(): array
    {
        $locations = [];

        foreach ($this->getCurrentOrganization()->stockLocations as $location) {
            $locations[$location->id] = $location->name;
        }

        return $locations;
    }

    protected function getLocationField(Baggage $bag)
    {
        if ($bag->location_id) {
            return '';
        }

        return Select::make(__('utils.items_select.locations.title'), 'location_id')
            ->placeholder(__('utils.items_select.locations.placeholder'))
            ->options($this->getLocations())
            ->rules(['required']);
    }

    protected function getExpirationField(Baggage $bag)
    {
        $itemID = $bag->item_id ?? $bag->stock_item_id;

        if ($itemID) {
            $item = StockItem::find($itemID);

            if (! $item?->stockCategory?->expiration_date) {
                return '';
            }
        }

        return Datepicker::make(__('utils.items_select.expiration'), 'expiration_date')->rules(['required']);
    }

    protected function getPriceField()
    {
        return Number::make(__('forms.stock_lots.lot_form.price.title'), 'price')
            ->placeholder(__('forms.stock_lots.lot_form.price.placeholder'))
            ->icon('euro')
            ->min(0)
            ->precision(2)
            ->step(0.5)
            ->rules(['nullable']);
    }
}

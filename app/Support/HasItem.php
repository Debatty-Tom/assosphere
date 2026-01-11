<?php

namespace App\Support;

use App\Models\StockItem;
use Hiker\Components\Fields\Datepicker\Datepicker;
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
            ->options($this->getItems());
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

    protected function getLoctionField()
    {
        return Select::make(__('utils.items_select.locations.title'), 'location_id')
            ->placeholder(__('utils.items_select.locations.placeholder'))
            ->options($this->getLocations());
    }

    protected function getExpirationField(Baggage $bag)
    {
        if ($bag->item_id) {
            $item = StockItem::find($bag->item_id);

            if (!$item->stockCategory->expiration_date) {
                return '';
            }
        }

        return Datepicker::make(__('utils.items_select.expiration'), 'expiration_date');
    }
}

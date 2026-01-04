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

        return Select::make('The item you want to add', 'item_id')
            ->placeholder('Select an item')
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
        return Select::make('Select a location', 'location_id')
            ->placeholder('Select a location')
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

        return Datepicker::make('Expiration date', 'expiration_date');
    }
}

<?php

namespace App\Hiker\Resources\StockLots\Forms;

use App\HasOrganization;
use App\Models\StockItem;
use Hiker\Components\Editor\Step;
use Hiker\Components\Fields\Datepicker\Datepicker;
use Hiker\Components\Fields\Field;
use Hiker\Components\Fields\Number\Number;
use Hiker\Components\Fields\Select\Select;
use Hiker\Components\Fields\Text\Text;
use Hiker\Nodes\Form;
use Hiker\Tracks\Baggage;

class StockLotForm extends Form
{
    use HasOrganization;
    /**
     * Get the form's subject line
     */
    public function subject(): string
    {
        return 'Stock Lot';
    }

    /**
     * Get the form's steps
     */
    public function steps(Baggage $bag): array
    {
        return [
            Step::make('First step', 'step_one')
                ->fields([
                    $this->getItemField($bag),
                    $this->getExpirationField($bag),
                    $this->getLoctionField(),
                    Number::make('Quantity', 'quantity')
                        ->min(1)
                        ->step(1)
                ])
        ];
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

    protected function getItemField(Baggage $bag)
    {
        if ($bag->item_id) {
            return '';
        }

        return Select::make()
            ->label('Select an item')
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
}

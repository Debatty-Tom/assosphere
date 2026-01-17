<?php

namespace App\Hiker\Resources\StockLocations\Forms;

use Hiker\Components\Editor\Step;
use Hiker\Components\Fields\Text\Text;
use Hiker\Components\Fields\Textarea\Textarea;
use Hiker\Nodes\Form;
use Hiker\Tracks\Baggage;

class StockLocationForm extends Form
{
    /**
     * Get the form's subject line
     */
    public function subject(): string
    {
        return __('forms.stock_locations.location_form.step');
    }

    /**
     * Get the form's steps
     */
    public function steps(Baggage $bag): array
    {
        return [
            Step::make($this->subject(), 'step_one')
                ->fields([
                    Text::make(__('forms.stock_locations.location_form.name'), 'name')->rules(['required']),
                    Textarea::make(__('forms.stock_locations.location_form.address'), 'address')->rules(['nullable']),
                ])
        ];
    }
}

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
        return 'stock_locations';
    }

    /**
     * Get the form's steps
     */
    public function steps(Baggage $bag): array
    {
        return [
            Step::make('First step', 'step_one')
                ->fields([
                    Text::make('Name', 'name'),
                    Textarea::make('Address', 'address'),
                ])
        ];
    }
}

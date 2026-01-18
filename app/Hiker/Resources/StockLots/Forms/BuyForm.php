<?php

namespace App\Hiker\Resources\StockLots\Forms;

use App\Support\HasItem;
use Hiker\Components\Editor\Step;
use Hiker\Components\Fields\Text\Text;
use Hiker\Nodes\Form;
use Hiker\Tracks\Baggage;

class BuyForm extends Form
{
    use HasItem;

    /**
     * Get the form's subject line
     */
    public function subject(): string
    {
        return __('forms.stock_lots.lot_form.step');
    }

    /**
     * Get the form's steps
     */
    public function steps(Baggage $bag): array
    {
        return [
            Step::make($this->subject(), 'step_one')
                ->fields([
                    $this->getExpirationField($bag),
                    $this->getLocationField($bag),
                    $this->getPriceField(),
                ])
        ];
    }
}

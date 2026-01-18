<?php

namespace App\Hiker\Resources\StockLots\Forms;

use App\Models\StockItem;
use App\Support\HasItem;
use App\Support\HasOrganization;
use Hiker\Components\Editor\Step;
use Hiker\Components\Fields\Datepicker\Datepicker;
use Hiker\Components\Fields\Money\Money;
use Hiker\Components\Fields\Number\Number;
use Hiker\Components\Fields\Select\Select;
use Hiker\Nodes\Form;
use Hiker\Tracks\Baggage;

class StockLotForm extends Form
{
    use HasOrganization, HasItem;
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
                    Number::make(__('forms.stock_lots.lot_form.quantity'), 'quantity')
                        ->min(1)
                        ->step(1)
                ])
        ];
    }
}

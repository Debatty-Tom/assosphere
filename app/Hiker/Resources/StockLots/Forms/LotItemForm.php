<?php

namespace App\Hiker\Resources\StockLots\Forms;

use App\Support\HasItem;
use App\Support\HasOrganization;
use App\Support\LotFormType;
use Hiker\Components\Editor\Step;
use Hiker\Components\Fields\Number\Number;
use Hiker\Components\Fields\Text\Text;
use Hiker\Nodes\Form;
use Hiker\Tracks\Baggage;

class LotItemForm extends Form
{
    use HasItem;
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
                    $bag->form_type === LotFormType::ProjectEdition->value
                        ? $this->getProjectEditionFields()
                        : null,
                ])
        ];
    }

    protected function getProjectEditionFields(): Number
    {
        return Number::make('Quantity', 'quantity')
                ->min(1)
                ->step(1);
    }
}

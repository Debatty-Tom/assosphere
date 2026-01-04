<?php

namespace App\Hiker\Resources\StockCategories\Forms;

use App\Support\ColorsEnum;
use Hiker\Components\Editor\Step;
use Hiker\Components\Fields\Select\Select;
use Hiker\Components\Fields\Switchfield\Switchfield;
use Hiker\Components\Fields\Text\Text;
use Hiker\Nodes\Form;
use Hiker\Tracks\Baggage;

class StockCategoryForm extends Form
{
    /**
     * Get the form's subject line
     */
    public function subject(): string
    {
        return 'Stock Category';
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
                    Select::make('Color', 'color')
                        ->placeholder('Select a color')
                        ->options(
                            $this->getColors()
                        ),
                    Switchfield::make('ExpirationDate', 'expiration_date'),
                ])
        ];
    }

    protected function getColors(): array
    {
        foreach (ColorsEnum::cases() as $case) {
            $colors[$case->value] = $case->value;
        }

        return $colors;
    }
}

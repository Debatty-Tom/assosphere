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
        return __('forms.stock_categories.category_form.step');
    }

    /**
     * Get the form's steps
     */
    public function steps(Baggage $bag): array
    {
        return [
            Step::make($this->subject(), 'step_one')
                ->fields([
                    Text::make(__('forms.stock_categories.category_form.name'), 'name')->rules(['required']),
                    Select::make(__('forms.stock_categories.category_form.color.title'), 'color')
                        ->placeholder(__('forms.stock_categories.category_form.color.placeholder'))
                        ->options(
                            $this->getColors()
                        )->rules(['required']),
                    Switchfield::make(__('forms.stock_categories.category_form.expiration_date'), 'expiration_date')
                        ->rules(['nullable']),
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

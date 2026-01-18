<?php

namespace App\Hiker\Resources\FileCategories\Forms;

use App\Support\ColorsEnum;
use Hiker\Components\Editor\Step;
use Hiker\Components\Fields\Select\Select;
use Hiker\Components\Fields\Text\Text;
use Hiker\Nodes\Form;
use Hiker\Tracks\Baggage;
use Hiker\Tracks\Trips\Trip;

class FileCategoryForm extends Form
{
    /**
     * Get the form's subject line
     */
    public function subject(): string
    {
        return __('forms.file_categories.step');
    }

    /**
     * Get the form's steps
     */
    public function steps(Baggage $bag): array
    {
        return [
            Step::make($this->subject(), 'step_one')
                ->fields([
                    Text::make(__('forms.file_categories.label'), 'name')->rules(['required']),
                    Select::make(__('forms.file_categories.color.title'), 'color')
                        ->placeholder(__('forms.file_categories.color.select'))
                        ->options(
                            collect(ColorsEnum::cases())
                                ->mapWithKeys(fn (ColorsEnum $color) => [
                                    $color->value => $color->getTranslatedColor(),
                                ])
                                ->toArray()
                        )
                        ->rules(['required']),
                ])
        ];
    }
}

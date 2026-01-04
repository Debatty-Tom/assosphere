<?php

namespace App\Hiker\Resources\FileCategories\Forms;

use App\Support\ColorsEnum;
use Hiker\Components\Editor\Step;
use Hiker\Components\Fields\Select\Select;
use Hiker\Components\Fields\Text\Text;
use Hiker\Nodes\Form;
use Hiker\Tracks\Baggage;

class FileCategoryForm extends Form
{
    /**
     * Get the form's subject line
     */
    public function subject(): string
    {
        return 'File Category';
    }

    /**
     * Get the form's steps
     */
    public function steps(Baggage $bag): array
    {
        return [
            Step::make('First step', 'step_one')
                ->fields([
                    Text::make('Label', 'name'),
                    Select::make('Category', 'category')
                        ->placeholder('Select a category')
                        ->options(ColorsEnum::cases())
                ])
        ];
    }
}

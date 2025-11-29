<?php

namespace App\Hiker\Resources\ProjectEditions\Forms;

use Hiker\Components\Editor\Step;
use Hiker\Components\Fields\Text\Text;
use Hiker\Nodes\Form;
use Hiker\Tracks\Baggage;

class ProjectEditionForm extends Form
{
    /**
     * Get the form's subject line
     */
    public function subject(): string
    {
        //
    }

    /**
     * Get the form's steps
     */
    public function steps(Baggage $bag): array
    {
        return [
            Step::make('First step', 'step_one')
                ->fields([
                    Text::make('Name', 'name')
                ])
        ];
    }
}

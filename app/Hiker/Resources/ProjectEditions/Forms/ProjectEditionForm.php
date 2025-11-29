<?php

namespace App\Hiker\Resources\ProjectEditions\Forms;

use Hiker\Components\Editor\Step;
use Hiker\Components\Fields\Datepicker\Datepicker;
use Hiker\Components\Fields\Text\Text;
use Hiker\Components\Fields\Textarea\Textarea;
use Hiker\Nodes\Form;
use Hiker\Tracks\Baggage;

class ProjectEditionForm extends Form
{
    /**
     * Get the form's subject line
     */
    public function subject(): string
    {
        return 'Project Edition';
    }

    /**
     * Get the form's steps
     */
    public function steps(Baggage $bag): array
    {
        return [
            Step::make('ProjectEdition', 'project_edition')
                ->fields([
                    Datepicker::make('Date', 'date'),
                    Textarea::make('Description', 'description'),
                ])
        ];
    }
}

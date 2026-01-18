<?php

namespace App\Hiker\Resources\ProjectEditions\Forms;

use Hiker\Components\Editor\Step;
use Hiker\Components\Fields\Datepicker\Datepicker;
use Hiker\Components\Fields\DateRangePicker\DateRangePicker;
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
        return __('forms.project_editions.edition_form.step');
    }

    /**
     * Get the form's steps
     */
    public function steps(Baggage $bag): array
    {
        return [
            Step::make($this->subject(), 'project_edition')
                ->fields([
                    DateRangePicker::make(__('forms.project_editions.edition_form.date'), 'date')
                        ->defaultStartDate(now())
                        ->defaultEndDate(now())
                        ->rules(['required']),
                    Textarea::make(__('forms.project_editions.edition_form.description'), 'description')
                        ->rules(['required']),
                ])
                ->wide()
        ];
    }
}

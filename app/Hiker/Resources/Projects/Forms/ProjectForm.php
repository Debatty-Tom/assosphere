<?php

namespace App\Hiker\Resources\Projects\Forms;

use Hiker\Components\Editor\Step;
use Hiker\Components\Fields\Select\Select;
use Hiker\Components\Fields\Text\Text;
use Hiker\Components\Fields\Textarea\Textarea;
use Hiker\Nodes\Form;
use Hiker\Tracks\Baggage;

class ProjectForm extends Form
{
    /**
     * Get the form's subject line
     */
    public function subject(): string
    {
        return __('forms.projects.project_form.step');
    }

    /**
     * Get the form's steps
     */
    public function steps(Baggage $bag): array
    {
        return [
            Step::make($this->subject(), 'project')
                ->fields([
                    Text::make(__('forms.projects.project_form.name'), 'name')->rules(['required']),
                    Textarea::make(__('forms.projects.project_form.description'), 'description')->rules(['required']),
                ])
        ];
    }
}

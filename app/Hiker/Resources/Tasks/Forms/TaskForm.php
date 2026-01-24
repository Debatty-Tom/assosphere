<?php

namespace App\Hiker\Resources\Tasks\Forms;

use App\Support\HasAssignedUsers;
use App\Support\HasOrganization;
use App\Support\HasWysiwyg;
use Hiker\Components\Editor\Step;
use Hiker\Components\Fields\Datepicker\Datepicker;
use Hiker\Components\Fields\Select\Select;
use Hiker\Components\Fields\Text\Text;
use Hiker\Nodes\Form;
use Hiker\Tracks\Baggage;

class TaskForm extends Form
{
    use HasWysiwyg, HasOrganization, HasAssignedUsers;
    /**
     * Get the form's subject line
     */
    public function subject(): string
    {
        return __('forms.tasks.task_form.step');
    }

    /**
     * Get the form's steps
     */
    public function steps(Baggage $bag): array
    {
        return [
            Step::make($this->subject(), 'step_one')
                ->fields(array_merge([
                    Text::make(__('forms.tasks.task_form.title'), 'title')->rules(['required']),
                    $this->getFeaturedWysiwig(),
                    DatePicker::make(__('forms.tasks.task_form.deadline'), 'date')->rules(['required']),
                ], $this->getSelects($bag))),
            Step::make(__('forms.tasks.task_form.step_two.title'), 'step_two')
                ->fields($this->getUserFields($bag))
        ];
    }

    protected function getSelects(Baggage $bag): array
    {
        if (! $bag->id && ($bag->project_edition_id || $bag->project_id)) {
            return [];
        }

        return [
            Select::make(__('forms.tasks.task_form.project_select.title'), 'project_id')
                ->emptyOption(__('forms.tasks.task_form.project_select.empty'))
                ->options($this->getOrganizationProjects())
                ->rules(['nullable']),
            Select::make(__('forms.tasks.task_form.edition_select.title'), 'project_edition_id')
                ->emptyOption(__('forms.tasks.task_form.edition_select.empty'))
                ->options($this->getOrganizationProjectEditions())
                ->rules(['nullable']),
        ];
    }
}

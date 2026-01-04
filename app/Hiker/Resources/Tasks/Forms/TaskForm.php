<?php

namespace App\Hiker\Resources\Tasks\Forms;

use App\HasOrganization;
use App\HasWysiwyg;
use App\Hiker\Resources\Tasks\Attributes\AssignedTo;
use App\Models\Task;
use Hiker\Components\Editor\Step;
use Hiker\Components\Fields\Checkbox\Checkbox;
use Hiker\Components\Fields\Checklist\Checklist;
use Hiker\Components\Fields\Datepicker\Datepicker;
use Hiker\Components\Fields\Radiolist\Radiolist;
use Hiker\Components\Fields\Select\Select;
use Hiker\Components\Fields\Text\Text;
use Hiker\Nodes\Form;
use Hiker\Tracks\Baggage;

class TaskForm extends Form
{
    use HasWysiwyg, HasOrganization;
    /**
     * Get the form's subject line
     */
    public function subject(): string
    {
        return 'Task';
    }

    /**
     * Get the form's steps
     */
    public function steps(Baggage $bag): array
    {
        return [
            Step::make('First step', 'step_one')
                ->fields(array_merge([
                    Text::make('Title', 'title'),
                    $this->getFeaturedWysiwig(),
                    DatePicker::make('Deadline', 'date'),
                ], $this->getSelects($bag))),
            Step::make('A', 'step_two')
                ->fields($this->getUserFields($bag))
        ];
    }

    protected function getUserFields(Baggage $bag): array
    {
        return [
            Checklist::make('Select the users you want to assign the task to:', 'assigned_to')
                ->options($this->getOrganizationUsers())
        ];
    }

    protected function getSelects(Baggage $bag): array
    {
        if ($bag->project_edition_id || $bag->project_id) {
            return [];
        }

        return [
            Select::make('Linked project', 'project_id')
                ->emptyOption('Not link to a project')
                ->options($this->getOrganizationProjects()),
            Select::make('Linked project edition', 'project_edition_id')
                ->emptyOption('Not link to a project edition')
                ->options($this->getOrganizationProjectEditions())
        ];
    }
}

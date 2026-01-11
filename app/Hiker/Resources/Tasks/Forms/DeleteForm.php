<?php

namespace App\Hiker\Resources\Tasks\Forms;

use App\Models\Task;
use App\Support\TaskStatus;
use Hiker\Components\Alert\Alert;
use Hiker\Components\Editor\Step;
use Hiker\Nodes\Form;
use Hiker\Tracks\Baggage;

class DeleteForm extends Form
{
    /**
     * Get the form's subject line
     */
    public function subject(): string
    {
        return __('forms.tasks.delete_form.step');
    }

    /**
     * Get the form's steps
     */
    public function steps(Baggage $bag): array
    {
        return [
            Step::make($this->subject(), 'step_one')
                ->fields($this->getFields($bag))
                ->save(__('utils.buttons.delete'), 'danger', 'bag')
        ];
    }

    protected function getFields(Baggage $bag): array
    {
        $fields = [];
        $task = Task::find($bag->id);

        if ($task->status === TaskStatus::Completed->value) {
            $fields[] = Alert::make()
                ->icon('warning-filled')
                ->title($this->subject())
                ->description(__('forms.tasks.delete_form.warning.completed'));
        }

        if ($task->status === TaskStatus::Pending->value) {
            $fields[] = Alert::make()
                ->icon('warning-filled')
                ->title($this->subject())
                ->description(__('forms.tasks.delete_form.waring.pending'));
        }

        return $fields;
    }
}

<?php

namespace App\Hiker\Resources\Tasks\Forms;

use App\Models\Task;
use App\TaskSatus;
use Hiker\Components\Alert\Alert;
use Hiker\Components\Editor\Step;
use Hiker\Components\Fields\Select\Select;
use Hiker\Components\Fields\Text\Text;
use Hiker\Nodes\Form;
use Hiker\Tracks\Baggage;

class DeleteForm extends Form
{
    /**
     * Get the form's subject line
     */
    public function subject(): string
    {
        return 'Delete task';
    }

    /**
     * Get the form's steps
     */
    public function steps(Baggage $bag): array
    {
        return [
            Step::make('First step', 'step_one')
                ->fields($this->getFields($bag))
                ->save('Delete', 'danger', 'bag')
        ];
    }

    protected function getFields(Baggage $bag): array
    {
        $fields = [];
        $task = Task::find($bag->id);

        if ($task->status === TaskSatus::Completed->value) {
            $fields[] = Alert::make()
                ->icon('warning-filled')
                ->title($this->subject())
                ->description('This task has been completed, you can delete it if you don‘t want to keep it.');
        }

        if ($task->status === TaskSatus::Pending->value) {
            $fields[] = Alert::make()
                ->icon('warning-filled')
                ->title($this->subject())
                ->description('Deleting this task is permanent. Because nobody completed it yet, make sure you don‘t need it anymore before deleting it.');
        }

        return $fields;
    }
}

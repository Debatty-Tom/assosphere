<?php

namespace App\Hiker\Resources\ProjectEditions\Forms;

use App\Models\ProjectEdition;
use Hiker\Components\Alert\Alert;
use Hiker\Components\Card\Card;
use Hiker\Components\Card\Modifiers\CardPadding;
use Hiker\Components\Editor\Step;
use Hiker\Components\Fields\Checkbox\Checkbox;
use Hiker\Components\Fields\Text\Text;
use Hiker\Components\Section\Section;
use Hiker\Nodes\Form;
use Hiker\Tracks\Baggage;
use Hiker\Views\Component;

class DeleteForm extends Form
{
    /**
     * Get the form's subject line
     */
    public function subject(): string
    {
        return 'Delete project edition';
    }

    /**
     * Get the form's steps
     */
    public function steps(Baggage $bag): array
    {
        $projectEdition = ProjectEdition::find($bag->id);

        return [
            $this->getWarningField('Tasks', $this->getCheckboxComponents($this->getTasks($projectEdition), true)),
            $this->getWarningField('Notes', $this->getCheckboxComponents($this->getNotes($projectEdition))),
            $this->getWarningField('Stock', $this->getCardComponents($this->getStockAssignments($projectEdition)), false),
            Step::make($this->subject(), 'confirm_delete')
                ->fields([
                    Alert::make()
                        ->icon('warning-filled')
                        ->title($this->subject())
                        ->description('Do you really want to delete this project edition ? **Cette action est irréversible !**'),
                ])
                ->save('Supprimer', 'danger', 'trash'),

        ];
    }

    protected function getWarningField(string $title, array $components, bool $checkbox = true): Component
    {
        if ($checkbox) {
            $subtitle = 'Please select the following resource that must be deleted with the project edition. If you don‘t select them, you will be able to find them in there dedicated index page to reassign them to another resource.';
        } else {
            $subtitle = 'These items will return to your storage, you can now reassign them.';
        }

        return Step::make($title, 'warning-'.$title)
            ->fields($components)
            ->description($subtitle);
    }

    protected function getCheckboxComponents(array $data, bool $allSelected = false): array
    {
        $checkboxes = [];

        foreach ($data as $item) {
            $checkboxes[] =
                Checkbox::make(
                    $item['title'], $item['type'] . '-' . $item['id']
                )->selected($allSelected);
        }

        return $checkboxes;
    }

    protected function getCardComponents(array $data): array
    {
        $components = [];

        foreach ($data as $item) {
            $components[] = Card::make([
                \Hiker\Components\Text\Text::make($item['quantity'] . ' ' . $item['title']),
            ])->padding(CardPadding::Tight);
        }

        return $components;
    }

    protected function getTasks(ProjectEdition $projectEdition): array
    {
        return $projectEdition->assignments()
            ->with('task')
            ->get()
            ->unique('task_id')
            ->map(fn($assignment) => [
                'id' => $assignment->task->id,
                'title' => $assignment->task->title,
                'type' => 'task',
            ])
            ->values()
            ->toArray();
    }

    protected function getNotes(ProjectEdition $projectEdition): array
    {
        return $projectEdition->notes()
            ->get()
            ->map(fn($note) => [
                'id' => $note->id,
                'title' => $note->title ?? 'Note #' . $note->id,
                'type' => 'note',
            ])
            ->toArray();
    }

    protected function getStockAssignments(ProjectEdition $projectEdition): array
    {
        return $projectEdition->stockAssignments()
            ->with('stockLot')
            ->get()
            ->map(fn($assignment) => [
                'id' => $assignment->id,
                'title' => $assignment->stockLot->stockItem->name,
                'quantity' => $assignment->stockLot->quantity,
            ])
            ->toArray();
    }
}

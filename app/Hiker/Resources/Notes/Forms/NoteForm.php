<?php

namespace App\Hiker\Resources\Notes\Forms;

use App\Support\HasOrganization;
use Hiker\Components\Editor\Step;
use Hiker\Components\Fields\Select\Select;
use Hiker\Components\Fields\Text\Text;
use Hiker\Components\Fields\Textarea\Textarea;
use Hiker\Nodes\Form;
use Hiker\Tracks\Baggage;

class NoteForm extends Form
{
    use HasOrganization;
    /**
     * Get the form's subject line
     */
    public function subject(): string
    {
        return 'Note';
    }

    /**
     * Get the form's steps
     */
    public function steps(Baggage $bag): array
    {
        return [
            Step::make('ProjectEdition', 'project_edition')
                ->fields(array_merge([
                    Text::make('Title', 'title'),
                    Textarea::make('Note', 'note'),
                ], $this->getSelects($bag)))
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
            Select::make('Linked project edition', 'project_edition_idw')
                ->emptyOption('Not link to a project edition')
                ->options($this->getOrganizationProjectEditions())
        ];
    }
}

<?php

namespace App\Hiker\Resources\Notes\Forms;

use App\Support\HasOrganization;
use App\Support\HasWysiwyg;
use Hiker\Components\Editor\Step;
use Hiker\Components\Fields\Select\Select;
use Hiker\Components\Fields\Text\Text;
use Hiker\Components\Fields\Textarea\Textarea;
use Hiker\Nodes\Form;
use Hiker\Tracks\Baggage;

class NoteForm extends Form
{
    use HasOrganization, HasWysiwyg;
    /**
     * Get the form's subject line
     */
    public function subject(): string
    {
        return __('forms.notes.note_form.step');
    }

    /**
     * Get the form's steps
     */
    public function steps(Baggage $bag): array
    {
        return [
            Step::make($this->subject(), 'project_edition')
                ->fields(array_merge([
                    Text::make(__('forms.notes.note_form.title'), 'title')->rules(['required']),
                    $this->getFeaturedWysiwig(__('forms.notes.note_form.note'), 'note'),
                ], $this->getSelects($bag)))
        ];
    }

    protected function getSelects(Baggage $bag): array
    {
        if (!$bag->id && ($bag->project_edition_id || $bag->project_id)) {
            return [];
        }

        return [
            Select::make(__('forms.notes.note_form.project_select.title'), 'project_id')
                ->emptyOption(__('forms.notes.note_form.project_select.empty'))
                ->options($this->getOrganizationProjects())
                ->rules(['nullable']),
            Select::make(__('forms.notes.note_form.project_edition_select.title'), 'project_edition_id')
                ->emptyOption(__('forms.notes.note_form.project_edition_select.empty'))
                ->options($this->getOrganizationProjectEditions())
                ->rules(['nullable']),
        ];
    }
}

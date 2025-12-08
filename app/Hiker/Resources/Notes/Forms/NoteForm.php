<?php

namespace App\Hiker\Resources\Notes\Forms;

use Hiker\Components\Editor\Step;
use Hiker\Components\Fields\Text\Text;
use Hiker\Components\Fields\Textarea\Textarea;
use Hiker\Nodes\Form;
use Hiker\Tracks\Baggage;

class NoteForm extends Form
{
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
                ->fields([
                    Text::make('Title', 'title'),
                    Textarea::make('Note', 'note'),
                ])
        ];
    }
}

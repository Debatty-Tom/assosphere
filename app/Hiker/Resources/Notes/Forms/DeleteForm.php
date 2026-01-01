<?php

namespace App\Hiker\Resources\Notes\Forms;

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
        return 'Delete note';
    }

    /**
     * Get the form's steps
     */
    public function steps(Baggage $bag): array
    {
        return [
            Step::make($this->subject(), 'confirm_delete')
                ->fields([
                    Alert::make()
                        ->icon('warning-filled')
                        ->title($this->subject())
                        ->description('Do you really want to delete this note ? **Cette action est irréversible !**'),
                ])
                ->save('Supprimer', 'danger', 'trash'),
        ];
    }
}

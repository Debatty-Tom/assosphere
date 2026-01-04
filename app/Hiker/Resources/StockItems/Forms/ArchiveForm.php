<?php

namespace App\Hiker\Resources\stockItems\Forms;

use Hiker\Components\Alert\Alert;
use Hiker\Components\Editor\Step;
use Hiker\Components\Fields\Text\Text;
use Hiker\Nodes\Form;
use Hiker\Tracks\Baggage;

class ArchiveForm extends Form
{
    /**
     * Get the form's subject line
     */
    public function subject(): string
    {
        return 'Archive item';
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
                        ->description('Because this item has some lots, you can only archive it. If an item is archived, you can no longer create lots from it. You can restore an archived item when you want!'),
                ])
                ->save('Archive', 'danger', 'trash'),
        ];
    }
}

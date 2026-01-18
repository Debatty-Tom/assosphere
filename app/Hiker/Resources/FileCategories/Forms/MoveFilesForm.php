<?php

namespace App\Hiker\Resources\FileCategories\Forms;

use App\Support\HasOrganization;
use Hiker\Components\Alert\Alert;
use Hiker\Components\Editor\Step;
use Hiker\Components\Fields\Select\Select;
use Hiker\Components\Fields\Text\Text;
use Hiker\Nodes\Form;
use Hiker\Tracks\Baggage;

class MoveFilesForm extends Form
{
    use HasOrganization;
    /**
     * Get the form's subject line
     */
    public function subject(): string
    {
        return __('forms.file_categories.move_files.step');
    }

    /**
     * Get the form's steps
     */
    public function steps(Baggage $bag): array
    {
        return [
            Step::make($this->subject(), 'step_one')
                ->fields([
                    Alert::make()
                        ->icon('warning-filled')
                        ->title($this->subject())
                        ->description(__('forms.file_categories.move_files.warning')),
                    Select::make(__('forms.file_categories.move_files.categories.title'), 'category')
                        ->placeholder(__('forms.file_categories.move_files.categories.placeholder'))
                        ->options($this->getCategories($bag))
                        ->rules(['required']),
                ])
                ->save(__('utils.buttons.delete'), 'danger', 'trash'),
        ];
    }

    protected function getCategories(Baggage $bag): array
    {
        return $this->getCurrentOrganization()
            ->fileCategories()
            ->where('id', '!=', $bag->id)
            ->pluck('name', 'id')
            ->toArray();
    }
}

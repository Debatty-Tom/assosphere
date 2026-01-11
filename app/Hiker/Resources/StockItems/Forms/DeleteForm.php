<?php

namespace App\Hiker\Resources\StockItems\Forms;

use App\Models\StockItem;
use Hiker\Components\Alert\Alert;
use Hiker\Components\Editor\Step;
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
        return __('forms.stock_items.delete_form.step');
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
                        ->description(__('forms.stock_items.delete_form.warning')),
                ])
                ->save(__('utils.buttons.delete'), 'danger', 'trash'),
        ];
    }
}

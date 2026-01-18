<?php

namespace App\Hiker\Resources\StockItems\Forms;

use App\Support\HasOrganization;
use Hiker\Components\Editor\Step;
use Hiker\Components\Fields\Select\Select;
use Hiker\Components\Fields\Text\Text;
use Hiker\Nodes\Form;
use Hiker\Tracks\Baggage;

class StockItemForm extends Form
{
    use HasOrganization;
    /**
     * Get the form's subject line
     */
    public function subject(): string
    {
        return __('forms.stock_items.item_form.step');
    }

    /**
     * Get the form's steps
     */
    public function steps(Baggage $bag): array
    {
        return [
            Step::make($this->subject(), 'step_one')
                ->fields([
                    Text::make(__('forms.stock_items.item_form.name'), 'name')->rules(['required']),
                    $this->getCategoryField($bag),
                ])
        ];
    }

    protected function getCategories(): array
    {
        return $this->getCurrentOrganization()->stockCategories()->pluck('name','id')->toArray();
    }

    protected function getCategoryField(Baggage $bag)
    {
        if ($bag->category) {
            return '';
        }

        return Select::make(__('forms.stock_items.item_form.category.title'), 'category')
            ->placeholder(__('forms.stock_items.item_form.category.placeholder'))
            ->options($this->getCategories())
            ->rules(['required']);
    }
}

<?php

namespace App\Hiker\Resources\StockItems\Forms;

use App\HasOrganization;
use Hiker\Components\Editor\Step;
use Hiker\Components\Fields\Datepicker\Datepicker;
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
        return 'stock_items';
    }

    /**
     * Get the form's steps
     */
    public function steps(Baggage $bag): array
    {
        return [
            Step::make('First step', 'step_one')
                ->fields([
                    Text::make('Name', 'name'),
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

        return Select::make('Category', 'category')
            ->placeholder('Setect a category')
            ->options($this->getCategories());
    }
}

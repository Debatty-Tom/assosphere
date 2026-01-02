<?php

namespace App\Hiker\Resources\StockCategories\Forms;

use App\HasOrganization;
use App\Models\StockCategory;
use Hiker\Components\Alert\Alert;
use Hiker\Components\Editor\Step;
use Hiker\Components\Fields\Select\Select;
use Hiker\Components\Fields\Text\Text;
use Hiker\Nodes\Form;
use Hiker\Tracks\Baggage;

class DeleteForm extends Form
{
    use HasOrganization;
    /**
     * Get the form's subject line
     */
    public function subject(): string
    {
        return 'Delete stock category';
    }

    /**
     * Get the form's steps
     */
    public function steps(Baggage $bag): array
    {
        return [
            Step::make('First step', 'step_one')
                ->fields([
                    Alert::make()
                        ->icon('warning-filled')
                        ->title($this->subject())
                        ->description('Before deleting this category, you need to decide wich other category will herit all this category items'),
                    Select::make('New category', 'stock_category')
                        ->placeholder('Choose a category')
                        ->options($this->getOtherCategories($bag))
                        ->rules(['required'])
                ])
                ->save('Delete', 'danger', 'bag'),
        ];
    }

    protected function getOtherCategories(Baggage $bag): array
    {
        $categories = [];

        $otherCategories = StockCategory::where('organization_id', $this->getCurrentOrganization()->id)->where('id', '!=', $bag->id)->get();
        foreach ($otherCategories as $category) {
            $categories[$category->id] = $category->name;
        }

        return $categories;
    }
}

<?php

namespace App\Hiker\Resources\StockCategories\Forms;

use App\Models\StockCategory;
use App\Support\HasOrganization;
use Hiker\Components\Alert\Alert;
use Hiker\Components\Editor\Step;
use Hiker\Components\Fields\Select\Select;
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
        return __('forms.stock_categories.delete_form.step');
    }

    /**
     * Get the form's steps
     */
    public function steps(Baggage $bag): array
    {
        return [
            Step::make($this->subject(), 'step_one')
                ->fields($this->getFields($bag))
                ->save(__('utils.buttons.delete'), 'danger', 'bag'),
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

    protected function getFields(Baggage $bag): array
    {
        $category = StockCategory::find($bag->id);
        if (count($category->items) > 0) {
            return [
                Alert::make()
                    ->icon('warning-filled')
                    ->title($this->subject())
                    ->description(__('forms.stock_categories.delete_form.warnings.other')),
                Select::make(__('forms.stock_categories.delete_form.categories.new'), 'stock_category')
                    ->placeholder(__('forms.stock_categories.delete_form.categories.placeholder'))
                    ->options($this->getOtherCategories($bag))
                    ->rules(['required'])
            ];
        }

        return [
            Alert::make()
                ->icon('warning-filled')
                ->title($this->subject())
                ->description(__('forms.stock_categories.delete_form.warning.delete')),
        ];
    }
}

<?php

namespace App\Hiker\Resources\StockLocations\Forms;

use App\Models\StockLocation;
use App\Models\StockLot;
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
        return __('forms.stock_locations.delete_form.step');
    }

    /**
     * Get the form's steps
     */
    public function steps(Baggage $bag): array
    {
        return [
            Step::make($this->subject(), 'step_one')
                ->fields($this->buildFields($bag)),
        ];
    }

    protected function buildFields(Baggage $bag): array
    {
        $location = StockLocation::find($bag->id);
        $otherLocations = StockLocation::where('organization_id', $this->getCurrentOrganization()->id)->where('id', '!=', $bag->id)->get();

        if ($this->hasNoOtherLocations($otherLocations)) {
            return $this->buildNoOtherLocationFields();
        }

        if ($this->isEmptyLocation($location)) {
            return $this->buildEmptyLocationFields();
        }

        if ($this->hasOnlyOneOtherLocation($otherLocations)) {
            return $this->buildSingleTargetFields();
        }

        return $this->buildMultipleTargetsFields($location, $otherLocations);
    }

    protected function hasNoOtherLocations($locations): bool
    {
        return $locations->isEmpty();
    }

    protected function hasOnlyOneOtherLocation($locations): bool
    {
        return $locations->count() === 1;
    }

    protected function isEmptyLocation(StockLocation $location): bool
    {
        return $location->stockLots->isEmpty();
    }

    protected function baseWarning(): Alert
    {
        return Alert::make()
            ->icon('warning-filled')
            ->title($this->subject())
            ->description(__('forms.stock_locations.delete_form.warning.base'));
    }

    protected function buildNoOtherLocationFields(): array
    {
        return [
            $this->baseWarning(),
            Alert::make()
                ->icon('warning-filled')
                ->title(__('forms.stock_locations.delete_form.no_location.title'))
                ->description(__('forms.stock_locations.delete_form.warning.no_location')),
            Select::make(__('forms.stock_locations.delete_form.no_location.select'), '')
                ->rules(['required'])
                ->options([]),
        ];
    }

    protected function buildEmptyLocationFields(): array
    {
        return [
            Alert::make()
                ->icon('warning-filled')
                ->title(__('forms.stock_locations.delete_form.empty_location.title'))
                ->description(__('forms.stock_locations.delete_form.empty_location.description')),
        ];
    }

    protected function buildSingleTargetFields(): array
    {
        return [
            $this->baseWarning(),
            Alert::make()
                ->icon('warning-filled')
                ->title(__('forms.stock_locations.delete_form.single_location.title'))
                ->description(__('forms.stock_locations.delete_form.single_location.description')),
        ];
    }

    protected function buildMultipleTargetsFields(
        StockLocation $location,
                      $otherLocations
    ): array {
        $fields = [
            $this->baseWarning(),
            Alert::make()
                ->icon('warning-filled')
                ->title(__('forms.stock_locations.delete_form.multiple_locations.title'))
                ->description(__('forms.stock_locations.delete_form.multiple_locations.description')),
            $this->globalMoveSelect($otherLocations),
        ];

        foreach ($location->stockLots as $lot) {
            $fields[] = $this->lotSelect($lot, $otherLocations);
        }

        return $fields;
    }

    protected function globalMoveSelect($locations): Select
    {
        return Select::make(__('forms.stock_locations.delete_form.global_select.title'), 'all')
            ->placeholder(__('forms.stock_locations.delete_form.global_select.placeholder'))
            ->options($this->locationOptions($locations))
            ->rules(['required']);
    }

    protected function lotSelect(StockLot $lot, $locations): Select
    {
        return Select::make(
            "{$lot->quantity} {$lot->stockItem->name}",
            "lot-{$lot->id}"
        )
            ->placeholder(__('forms.stock_locations.delete_form.lot_select'))
            ->options($this->locationOptions($locations))
            ->rules(['required']);
    }

    protected function locationOptions($locations): array
    {
        return $locations->pluck('name', 'id')->toArray();
    }
}

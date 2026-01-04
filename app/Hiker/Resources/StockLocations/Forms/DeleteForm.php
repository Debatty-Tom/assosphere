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
        return 'Delete a stock location';
    }

    /**
     * Get the form's steps
     */
    public function steps(Baggage $bag): array
    {
        return [
            Step::make('First step', 'step_one')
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
            ->description('Before deleting this location, you will need to move all the location’s items');
    }

    protected function buildNoOtherLocationFields(): array
    {
        return [
            $this->baseWarning(),
            Alert::make()
                ->icon('warning-filled')
                ->title('Not enough stock locations')
                ->description('You must create another location before deleting this one.'),
            Select::make('No Location to choose')
                ->rules(['required'])
                ->options([]),
        ];
    }

    protected function buildEmptyLocationFields(): array
    {
        return [
            Alert::make()
                ->icon('warning-filled')
                ->title('This location has no stock lots')
                ->description('You can safely delete this location.'),
        ];
    }

    protected function buildSingleTargetFields(): array
    {
        return [
            $this->baseWarning(),
            Alert::make()
                ->icon('warning-filled')
                ->title('Only one other location')
                ->description('All items will be moved automatically.'),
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
                ->title('Move all items at once')
                ->description('Select a location to move everything to the same place or define it for each lot.'),
            $this->globalMoveSelect($otherLocations),
        ];

        foreach ($location->stockLots as $lot) {
            $fields[] = $this->lotSelect($lot, $otherLocations);
        }

        return $fields;
    }

    protected function globalMoveSelect($locations): Select
    {
        return Select::make('Move all items to:', 'all')
            ->placeholder('Select a new location')
            ->options($this->locationOptions($locations));
    }

    protected function lotSelect(StockLot $lot, $locations): Select
    {
        return Select::make(
            "{$lot->quantity} {$lot->stockItem->name}",
            "lot-{$lot->id}"
        )
            ->placeholder('Select a new location')
            ->options($this->locationOptions($locations));
    }

    protected function locationOptions($locations): array
    {
        return $locations->pluck('name', 'id')->toArray();
    }
}

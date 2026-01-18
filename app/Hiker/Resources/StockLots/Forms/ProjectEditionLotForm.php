<?php

namespace App\Hiker\Resources\StockLots\Forms;

use App\Models\StockItem;
use App\Support\HasAssignedUsers;
use App\Support\HasItem;
use App\Support\HasProjectEdition;
use Hiker\Components\Alert\Alert;
use Hiker\Components\Card\Card;
use Hiker\Components\Editor\Step;
use Hiker\Nodes\Form;
use Hiker\Tracks\Baggage;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;

class ProjectEditionLotForm extends Form
{
    use HasItem, HasAssignedUsers, HasProjectEdition;
    /**
     * Get the form's subject line
     */
    public function subject(): string
    {
        return __('forms.stock_lots.edition_form.step');
    }

    /**
     * Get the form's steps
     */
    public function steps(Baggage $bag): array
    {
        return [
            Step::make($this->subject(), 'step_two')
                ->fields($this->getFields($bag))
        ];
    }

    protected function getFields(Baggage $bag): array
    {
        $item = StockItem::findOrFail($bag->item_id);

        $availableLots = $this->availableLots($item);
        $itemsAvailable = $availableLots->sum('quantity');

        if ($itemsAvailable < $bag->quantity) {
            return $this->missingStockFields($item, $availableLots, $bag, $itemsAvailable);
        }

        $bag->setAttribute('enoughItems', true);

        return $this->usedLotsFields($item, $availableLots, $bag);
    }

    protected function availableLots(StockItem $item): Collection
    {
        return $item->stockLots()->available()->get();
    }


    protected function missingStockFields(
        StockItem $item,
        Collection $availableLots,
        Baggage $bag,
        int $itemsAvailable
    ): array {
        $missingCount = $bag->quantity - $itemsAvailable;

        return array_merge(
            [
                Alert::make()
                    ->icon('warning-filled')
                    ->title(__('forms.stock_lots.edition_form.missing.warning.title'))
                    ->description(__('forms.stock_lots.edition_form.missing.warning.description', ['missingCount' => $missingCount, 'name' => $item->name])),

                $this->getUserFields(
                    $bag,
                    isArray: false,
                    label: __('forms.stock_lots.edition_form.missing.users'),
                ),
            ],
            $this->usedLotsFields($item, $availableLots, $bag)
        );
    }

    protected function usedLotsFields(
        StockItem $item,
        Collection $availableLots,
        Baggage $bag
    ): array {
        $sortedLots = $this->sortLotsByExpirationIfNeeded($item, $availableLots);
        $usedLots = $this->selectLots($sortedLots, $bag->quantity);

        $this->setBagAttributes($bag, $usedLots);

        return array_merge(
            [$this->usedLotsAlert()],
            $this->lotCards($usedLots)
        );
    }

    protected function usedLotsAlert(): Alert
    {
        return Alert::make()
            ->icon('box')
            ->title(__('forms.stock_lots.edition_form.used.title'))
            ->description(__('forms.stock_lots.edition_form.used.description'));
    }

    protected function sortLotsByExpirationIfNeeded(
        StockItem $item,
        Collection $lots
    ): Collection {
        if (!$item->stockCategory->expiration_date) {
            return $lots;
        }

        return $lots->sortBy(
            fn ($lot) => $lot->expiration_date
        );
    }

    protected function selectLots(Collection $lots, int $quantity): SupportCollection
    {
        $remaining = $quantity;

        return $lots->map(function ($lot) use (&$remaining) {
            if ($remaining <= 0) {
                return null;
            }

            $taken = min($lot->quantity, $remaining);
            $remaining -= $taken;

            return [
                'lot' => $lot,
                'taken' => $taken,
            ];
        })->filter()->values();
    }


    protected function lotCards(SupportCollection $lots): array
    {
        return $lots->map(
            fn ($data) => Card::make($this->getStockData($data['lot']))
        )->all();
    }

    protected function setBagAttributes(Baggage $bag, SupportCollection $usedLots): void
    {
        $lastLot = $usedLots->last();
        if ($lastLot) {
            $bag->setAttribute('last_lot_count', $lastLot['taken']);
        }

        $lotIds = $usedLots->map(fn($d) => $d['lot']->id)->values()->all();
        $bag->setAttribute('lots_ids', $lotIds);
    }
}

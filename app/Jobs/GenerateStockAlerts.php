<?php

namespace App\Jobs;

use App\Models\StockAlert;
use App\Models\StockItem;
use App\Models\StockLot;
use App\Support\AlertType;
use App\Support\LotStatus;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

class GenerateStockAlerts implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        $existingAlerts = $this->getExistingAlerts();

        $this->processStockLots($existingAlerts);
        $this->processStockItems($existingAlerts);
    }

    protected function getExistingAlerts(): EloquentCollection
    {
        return StockAlert::get()
            ->groupBy(function ($alert) {
                return $alert->type . '_' . ($alert->stock_lot_id ?? $alert->stock_item_id);
            });
    }

    protected function processStockLots(Collection $existingAlerts): void
    {
        $expirationLimit = now()->addMonth();

        StockLot::with('stockAssignment.projectEdition')
            ->chunk(50, function ($lots) use (
                $existingAlerts,
                $expirationLimit
            ) {
                $lots->each(function (StockLot $lot) use ($existingAlerts, $expirationLimit) {
                    $this->handleProjectEditionStockLot($lot, $existingAlerts);
                    $this->handleExpirationStockLot($lot, $existingAlerts, $expirationLimit);
                });
            });
    }


    protected function handleProjectEditionStockLot(StockLot $lot, Collection $existingAlerts): void
    {
        $projectKey = AlertType::ProjectEdition->value . '_' . $lot->id;

        if ($lot->status === LotStatus::ToBuy->value && !isset($existingAlerts[$projectKey])) {
            StockAlert::create([
                'type' => AlertType::ProjectEdition->value,
                'stock_lot_id' => $lot->id,
                'project_edition_id' => $lot->stockAssignment->project_edition_id,
                'organization_id' => $lot->organization_id,
            ]);
        }
    }

    protected function handleExpirationStockLot(StockLot $lot, Collection $existingAlerts, $expirationLimit): void
    {
        $expirationKey = AlertType::Expiration->value . '_' . $lot->id;

        if ($lot->expiration_date &&
            $lot->expiration_date->lte($expirationLimit) &&
            !isset($existingAlerts[$expirationKey])
        ) {
            StockAlert::create([
                'type' => AlertType::Expiration->value,
                'stock_lot_id' => $lot->id,
                'organization_id' => $lot->organization_id,
            ]);
        }
    }

    protected function processStockItems(Collection $existingAlerts): void
    {
        StockItem::withSum('stockLots as total_stock', 'quantity')
            ->chunk(50, function (Collection $items) use ($existingAlerts) {
                $items->each(fn(StockItem $item) => $this->handleItem($item, $existingAlerts));
            });
    }

    protected function handleItem(StockItem $item, Collection $existingAlerts): void
    {
        $hasStock = ($item->total_stock ?? 0) > 0;

        $itemKey = AlertType::Item->value . '_' . $item->id;

        if (!$hasStock && !isset($existingAlerts[$itemKey])) {
            StockAlert::create([
                'type' => AlertType::Item->value,
                'stock_item_id' => $item->id,
                'organization_id' => $item->organization_id,
            ]);
        }
    }

}

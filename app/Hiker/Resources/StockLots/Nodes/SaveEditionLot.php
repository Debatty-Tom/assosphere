<?php

namespace App\Hiker\Resources\StockLots\Nodes;

use App\Models\Assignment;
use App\Models\ProjectEdition;
use App\Models\StockAssignment;
use App\Models\StockItem;
use App\Models\StockLot;
use App\Models\Task;
use App\Support\HasOrganization;
use App\Support\HasProjectEdition;
use App\Support\LotAvailability;
use App\Support\LotStatus;
use App\Support\TaskStatus;
use Hiker\Tracks\Baggage;
use Hiker\Tracks\Node;
use Hiker\Tracks\Nodes\Saveable;
use Hiker\Tracks\Trips\Trip;
use Illuminate\Support\Facades\Auth;

class SaveEditionLot extends Node implements Saveable
{
    use HasOrganization, HasProjectEdition;

    protected $model;

    /**
     * Run the saveable node
     *
     * @param \Hiker\Tracks\Trips\Trip $trip
     * @return void
     */
    public function execute(Trip $trip): void
    {
        $bag = $trip->baggage();

        if ($bag->enoughItems) {
            $this->handleEnoughStock($bag);
        } else {
            $this->handleMissingStock($bag, $trip);
        }
    }

    public function model()
    {
        return $this->model;
    }

    protected function handleEnoughStock(Baggage $bag): void
    {
        foreach ($bag->lots_ids as $index => $lotId) {
            $lot = StockLot::find($lotId);

            if ($index + 1 === count($bag->lots_ids)) {
                $consumedLot = $lot->replicate();
                $consumedLot->quantity = $bag->last_lot_count;
                $consumedLot->status = LotStatus::InStock->value;
                $consumedLot->availability = LotAvailability::Booked->value;
                $consumedLot->save();

                $lot->quantity -= $bag->last_lot_count;
                $lot->save();

                $this->assignLot($consumedLot->id, $bag);
            } else {
                $this->assignLot($lot->id, $bag);
            }
        }
    }

    protected function handleMissingStock(Baggage $bag, Trip $trip): void
    {
        if ($bag->lots_ids) {
            foreach ($bag->lots_ids as $lotId) {
                $this->assignLot($lotId, $bag);
            }
        }

        $this->model = $trip->resource()->modelOrNew();
        $this->model->stock_item_id = $bag->item_id;
        $this->model->stock_location_id = null;
        $this->model->quantity = $bag->last_lot_count ?? $bag->quantity;
        $this->model->expiration_date = null;
        $this->model->status = LotStatus::ToBuy->value;
        $this->model->availability = LotAvailability::Booked->value;
        $this->model->organization_id = $this->getCurrentOrganization()->id;

        $this->model->save();

        $this->assignLot($this->model->id, $bag);

        $this->newEditionTask($bag, $this->model->id);
    }

    protected function assignLot(int $lotId, Baggage $bag): void
    {
        StockAssignment::create([
            'stock_lot_id' => $lotId,
            'project_edition_id' => $bag->project_edition_id,
            'organization_id' => $this->getCurrentOrganization()->id,
        ]);
    }

    protected function newEditionTask(Baggage $bag, int $lotId): void
    {
        if (! $bag->assigned_to) {
            return;
        }

        $item = StockItem::find($bag->item_id);

        $projectEdition = ProjectEdition::find($bag->project_edition_id);

        $task = Task::create([
            'title' => __('utils.lot_task.title', ['count' => $bag->last_lot_count ?? $bag->quantity, 'name' => $item->name]),
            'description' => __('utils.lot_task.description', ['count' => $bag->last_lot_count ?? $bag->quantity, 'name' => $item->name, 'project_edition' => $this->getProjectEditionName($projectEdition)]),
            'date' => $projectEdition->start_date,
            'status' => TaskStatus::Pending->value,
            'organization_id' => $this->getCurrentOrganization()->id,
        ]);

        $assignedTo = json_decode($bag->assigned_to, true) ?? [];

        foreach ($assignedTo as $userId){
            if ($userId === null){
                continue;
            }

            Assignment::create([
                'user_id' => $userId,
                'task_id' => $task->id,
                'assigned_by' => Auth::id(),
                'project_edition_id' => $bag->project_edition_id ?? null,
                'project_id' => null,
                'stock_lot_id' => $lotId,
            ]);
        }
    }
}


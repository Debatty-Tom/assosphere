<?php

namespace App\Hiker\Resources\StockLots\Nodes;

use App\Models\Assignment;
use App\Models\ProjectEdition;
use App\Models\StockAssignment;
use App\Models\StockItem;
use App\Models\StockLot;
use App\Models\Task;
use App\Support\HasOrganization;
use App\Support\LotStatus;
use App\Support\TaskSatus;
use Hiker\Tracks\Baggage;
use Hiker\Tracks\Node;
use Hiker\Tracks\Nodes\Saveable;
use Hiker\Tracks\Trips\Trip;
use Illuminate\Support\Facades\Auth;

class SaveEditionLot extends Node implements Saveable
{
    use HasOrganization;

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

        $this->model = $trip->resource()->modelOrNew();
        $this->model->stock_item_id = $bag->item_id;
        $this->model->stock_location_id = null;
        $this->model->quantity = $bag->last_lot_count ?? $bag->quantity;
        $this->model->expiration_date = null;
        $this->model->status = $bag->enoughItems ? LotStatus::InStock->value : LotStatus::ToBuy->value;
        $this->model->organization_id = $this->getCurrentOrganization()->id;

        $this->model->save();

        $this->newStockAssignments($bag, $this->model);

        $this->newEditionTask($bag);
    }

    public function model()
    {
        return $this->model;
    }

    protected function newStockAssignments(Baggage $bag, StockLot $newLot): void
    {
        if ($bag->lots_ids) {
            foreach ($bag->lots_ids as $index => $lotId) {
                if ($index + 1 === count($bag->lots_ids)) {
                    $lot = StockLot::find($lotId);

                    $lot->quantity = $lot->quantity - $bag->last_lot_count;
                    $lot->save();
                }

                StockAssignment::create([
                    'stock_lot_id' => $lotId,
                    'project_edition_id' => $bag->project_edition_id,
                    'organization_id' => $this->getCurrentOrganization()->id,
                ]);
            }
        }

        StockAssignment::create([
            'stock_lot_id' => $newLot->id,
            'project_edition_id' => $bag->project_edition_id,
            'organization_id' => $this->getCurrentOrganization()->id,
        ]);
    }

    protected function newEditionTask(Baggage $bag): void
    {
        if (! $bag->assigned_to) {
            return;
        }

        $item = StockItem::find($bag->item_id);

        $projectEdition = ProjectEdition::find($bag->project_edition_id);

        $task = Task::create([
            'title' => "Get {$bag->last_lot_count} {$item->name}",
            'description' => "You need to get {$bag->last_lot_count} {$item->name} for the project edition: {$projectEdition->project->name} - {$projectEdition->date->format('d-m-Y')}.",
            'date' => $projectEdition->date,
            'status' => TaskSatus::Pending->value,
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
            ]);
        }
    }
}


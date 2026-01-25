<?php

namespace App\Hiker\Resources\ProjectEditions\Nodes;

use App\Support\HasCheckBox;
use App\Support\LotAvailability;
use Hiker\Tracks\Node;
use Hiker\Tracks\Nodes\Runnable;
use Hiker\Tracks\Trips\Trip;

class Delete extends Node implements Runnable
{
    use HasCheckBox;

    public function execute(Trip $trip): void
    {
        $projectEdition = $trip->resource()->model();


        $taskIds  = $this->extractCheckedIds($trip->baggage(), 'task-');
        $noteIds  = $this->extractCheckedIds($trip->baggage(), 'note-');

        if ($projectEdition->notes) {
            foreach ($projectEdition->notes as $note) {
                if (in_array($note->id, $noteIds, true)) {
                    $note->delete();
                } else {
                    $note->update(['project_edition_id' => null]);
                }

            }
        }

        if ($projectEdition->assignments) {
            foreach ($projectEdition->assignments as $assignment) {
                if (in_array($assignment->task->id, $taskIds, true)) {
                    $assignment->delete();
                } else {
                    $assignment->update(['project_edition_id' => null]);
                }
            }
        }

        if ($projectEdition->stockAlerts) {
            foreach ($projectEdition->stockAlerts as $stockAlert) {
                $stockAlert->delete();
            }
        }

        if ($projectEdition->stockAssignments) {
            foreach ($projectEdition->stockAssignments as $stockAssignment) {
                $stockAssignment->stockLot->availability = LotAvailability::Available->value;
                $stockAssignment->stockLot->save();

                $stockAssignment->delete();
            }
        }

        $projectEdition->delete();
    }
}

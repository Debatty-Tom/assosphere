<?php

namespace App\Hiker\Resources\ProjectEditions\Nodes;

use Hiker\Tracks\Node;
use Hiker\Tracks\Nodes\Runnable;
use Hiker\Tracks\Trips\Trip;

class Delete extends Node implements Runnable
{
    public function execute(Trip $trip): void
    {
        $projectEdition = $trip->resource()->model();


        $taskIds  = $this->extractCheckedIds($trip->baggage(), 'task-');
        $noteIds  = $this->extractCheckedIds($trip->baggage(), 'note-');

        if ($projectEdition->notes) {
            foreach ($projectEdition->notes as $note) {
                if (array_seatch($note->id, $noteIds)) {
                    $note->delete();
                } else {
                    $note->update(['project_edition_id' => null]);
                }
            }
        }

        if ($projectEdition->assignments) {
            foreach ($projectEdition->assignments as $assignment) {
                if (array_seatch($assignment->task->id, $taskIds)) {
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
                $stockAssignment->delete();
            }
        }

        $projectEdition->delete();
    }

    protected function extractCheckedIds($bag, string $prefix): array
    {
        return collect($bag)
            ->filter(fn ($value, $key) =>
                str_starts_with($key, $prefix) && $value === true
            )
            ->keys()
            ->map(fn ($key) => (int) str_replace($prefix, '', $key))
            ->toArray();
    }

}

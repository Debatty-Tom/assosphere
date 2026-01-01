<?php

namespace App\Hiker\Resources\Projects\Nodes;

use App\HasCheckBox;
use Hiker\Tracks\Node;
use Hiker\Tracks\Nodes\Runnable;
use Hiker\Tracks\Trips\Trip;

class Delete extends Node implements Runnable
{
    public function execute(Trip $trip): void
    {
        $project = $trip->resource()->model();


        if ($project->notes) {
            foreach ($project->notes as $note) {
                $note->delete();
            }
        }

        if ($project->assignments) {
            foreach ($project->assignments as $assignment) {
                $assignment->delete();
            }
        }

        if ($project->projectEditions) {
            foreach ($project->projectEditions as $projectEdition) {
                foreach ($projectEdition->notes as $projectEditionNote) {
                    $projectEditionNote->delete();
                }

                foreach ($projectEdition->assignments as $projectEditionAssignment) {
                    $projectEditionAssignment->task->delete();
                    $projectEditionAssignment->delete();
                }

                foreach ($projectEdition->stockAlerts as $projectEditionStockAlert) {
                    $projectEditionStockAlert->delete();
                }

                foreach ($projectEdition->stockAssignments as $projectEditionStockAssignment) {
                    $projectEditionStockAssignment->stockLot->delete();
                    $projectEditionStockAssignment->delete();
                }

                $projectEdition->delete();
            }
        }

        $project->delete();
    }
}

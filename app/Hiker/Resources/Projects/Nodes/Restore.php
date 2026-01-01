<?php

namespace App\Hiker\Resources\Projects\Nodes;

use App\HasCheckBox;
use Hiker\Tracks\Node;
use Hiker\Tracks\Nodes\Runnable;
use Hiker\Tracks\Trips\Trip;

class Restore extends Node implements Runnable
{
    public function execute(Trip $trip): void
    {
        $project = $trip->resource()->model();


        if ($project->notes) {
            foreach ($project->notes as $note) {
                $note->restore();
            }
        }

        if ($project->assignments) {
            foreach ($project->assignments as $assignment) {
                $assignment->restore();
            }
        }

        if ($project->projectEditions) {
            foreach ($project->projectEditions as $projectEdition) {
                foreach ($projectEdition->notes as $projectEditionNote) {
                    $projectEditionNote->restore();
                }

                foreach ($projectEdition->assignments as $projectEditionAssignment) {
                    $projectEditionAssignment->task->restore();
                    $projectEditionAssignment->restore();
                }

                foreach ($projectEdition->stockAlerts as $projectEditionStockAlert) {
                    $projectEditionStockAlert->restore();
                }

                foreach ($projectEdition->stockAssignments as $projectEditionStockAssignment) {
                    $projectEditionStockAssignment->stockLot->restore();
                    $projectEditionStockAssignment->restore();
                }

                $projectEdition->restore();
            }
        }

        $project->restore();
    }
}

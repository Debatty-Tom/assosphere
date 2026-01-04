<?php

namespace App\Support;

use App\Models\ProjectEdition;
use Illuminate\Database\Eloquent\Model;

trait HasProjectEdition
{
    protected function getResourceWithRelations(Model|null $model = null)
    {
        return ProjectEdition::with('project', 'stockAssignments')->findOrFail($model->id ?? $this->resource->id());
    }

    protected function getProjectEditionName(ProjectEdition $projectEdition): string
    {
        $project = $projectEdition->project;

        return $project->name . ' - ' . $projectEdition->date->format('d-m-Y');
    }
}

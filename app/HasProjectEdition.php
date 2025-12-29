<?php

namespace App;

use App\Models\ProjectEdition;
use Illuminate\Database\Eloquent\Model;

trait HasProjectEdition
{
    protected function getResourceWithRelations(Model|null $model = null)
    {
        return ProjectEdition::with('project', 'stockAssignments')->findOrFail($model->id ?? $this->resource->id());
    }
}

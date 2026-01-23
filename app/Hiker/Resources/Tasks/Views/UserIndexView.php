<?php

namespace App\Hiker\Resources\Tasks\Views;

use App\Hiker\Resources\Tasks\Task;
use App\Support\HasOrganization;
use Hiker\Components\Tableview\ResourceTable;
use Hiker\Nodes\Views\Index as ResourceIndex;
use Hiker\Tracks\Trips\Trip;
use Illuminate\Support\Facades\Auth;

class UserIndexView extends ResourceIndex
{
    use HasOrganization;

    protected function getTableview(Trip $trip)
    {
        return ResourceTable::make(Task::class)
            ->setComponentId('task-index')
            ->rowsQuery(function ($table) use ($trip) {
                return $table->prepareResourceQuery()
                    ->whereHas('assignments', function ($q) use ($trip) {
                        $q->where('organization_id', $this->getCurrentOrganization()->id);
                        $q->where('user_id', Auth::id());
                    });
            })
            ->keyBy($trip->resource()::newModel()->getKeyName())
            ->cta($trip->resource()::hasRoadmap('draft'))
            ->addUrl($this->getDraftUrl($trip))
            ->onAction('deleted_filter', [$this, 'setQuery'])
            ->query('deleted_filter', [$this, 'deleted_filter'])
            ->setQuery([
                'deleted_filter' => request()->input('index-deleted_filter'),
            ]);
    }
}

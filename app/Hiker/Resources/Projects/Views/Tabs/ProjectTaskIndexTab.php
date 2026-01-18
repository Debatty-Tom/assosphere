<?php

namespace App\Hiker\Resources\Projects\Views\Tabs;

use App\Hiker\Resources\Tasks\Task;
use App\Support\HasResourceTable;
use Hiker\Components\InnerTabs\InnerTab;
use Hiker\Components\Tableview\ResourceTable;
use Hiker\Tracks\Trips\Trip;

class ProjectTaskIndexTab extends InnerTab
{
    use HasResourceTable;
    /**
     * Create a new InnerTab instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct('Tasks');

        $this->label(__('views.projects.tasks.label'));
    }

    public function components(Trip $trip)
    {
        $resource = $trip->resource();

        return [
            ResourceTable::make(Task::class)
                ->setComponentId('index')
                ->rowsQuery(function ($table) use ($resource) {
                    return $table->prepareResourceQuery()
                        ->whereHas('assignments', function ($q) use ($resource) {
                            $q->where('project_id', $resource->id);
                        });
                })
                ->cta(Task::class::hasRoadmap('draft'))
                ->addUrl($this->getDraftUrlFromResource(new Task, ['project_id' => $resource->id]))
        ];
    }
}

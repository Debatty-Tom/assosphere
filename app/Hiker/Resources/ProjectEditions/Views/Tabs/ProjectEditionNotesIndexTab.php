<?php

namespace App\Hiker\Resources\ProjectEditions\Views\Tabs;

use App\Hiker\Resources\Notes\Note;
use App\Support\HasResourceTable;
use Hiker\Components\InnerTabs\InnerTab;
use Hiker\Components\Tableview\ResourceTable;
use Hiker\Tracks\Trips\Trip;

class ProjectEditionNotesIndexTab extends InnerTab
{
    use HasResourceTable;
    /**
     * Create a new InnerTab instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct('Notes');

        $this->label(__('views.project_editions.notes.label'));
    }

    public function components(Trip $trip)
    {
        $resource = $trip->resource();

        return [
            ResourceTable::make(Note::class)
                ->setComponentId('index')
                ->rowsQuery(function ($table) use ($resource) {
                    return $table->prepareResourceQuery()
                        ->where('project_edition_id', $resource->id);
                })
                ->cta(Note::class::hasRoadmap('draft'))
                ->addUrl($this->getDraftUrlFromResource(new Note, ['project_edition_id' => $resource->id]))
        ];
    }
}

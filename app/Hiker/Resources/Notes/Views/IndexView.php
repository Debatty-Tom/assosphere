<?php

namespace App\Hiker\Resources\Notes\Views;

use App\HasOrganization;
use Hiker\Components\Tableview\ResourceTable;
use Hiker\Nodes\Views\Index as ResourceIndex;
use Hiker\Tracks\Trips\Trip;

class IndexView extends ResourceIndex
{
    use HasOrganization;

    protected function getTableview(Trip $trip)
    {
        return ResourceTable::make($trip->resource())
            ->setComponentId('index')
            ->rowsQuery(function ($table) {
                return $table->prepareResourceQuery()
                    ->whereHas('organization', function ($q) {
                        $q->where('organization_id', $this->getCurrentOrganization()->id);
                    });
            })
            ->cta($trip->resource()::hasRoadmap('draft'))
            ->addUrl($this->getDraftUrl($trip));
    }
}

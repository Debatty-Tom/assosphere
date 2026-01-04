<?php

namespace App\Hiker\Resources\Notes\Views;

use App\Support\HasOrganization;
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
            ->cta($trip->resource()::hasRoadmap('draft'))
            ->addUrl($this->getDraftUrl($trip));
    }
}

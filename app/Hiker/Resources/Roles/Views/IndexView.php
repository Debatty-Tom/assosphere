<?php

namespace App\Hiker\Resources\Roles\Views;

use App\HasOrganization;
use App\Hiker\Resources\Roles\Role;
use Hiker\Components\Tableview\ResourceTable;
use Hiker\Nodes\Views\Index as ResourceIndex;
use Hiker\Tracks\Trips\Trip;

class IndexView extends ResourceIndex
{
    use HasOrganization;

    protected function getTableview(Trip $trip)
    {
        return ResourceTable::make(Role::class, $this->getCurrentOrganization(), 'roles')
            ->setComponentId('index')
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

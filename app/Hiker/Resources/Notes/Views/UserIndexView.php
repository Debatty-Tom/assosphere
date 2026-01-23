<?php

namespace App\Hiker\Resources\Notes\Views;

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
        return ResourceTable::make($trip->resource())
            ->setComponentId('index')
            ->rowsQuery(function ($table) use ($trip) {
                return $table->prepareResourceQuery()
                    ->where('organization_id', $this->getCurrentOrganization()->id)
                    ->where('author_id', Auth::id());
            })
            ->cta($trip->resource()::hasRoadmap('draft'))
            ->addUrl($this->getDraftUrl($trip));
    }
}

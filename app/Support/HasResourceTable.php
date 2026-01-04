<?php

namespace App\Support;

use Hiker\Resource;

trait HasResourceTable
{
    protected function getDraftUrlFromResource(Resource $resource, array $params = [])
    {
        $resourceKey = call_user_func([get_class($resource), 'key']);

        return route('hiker.client.resource.draft', array_merge(['resource' => $resourceKey], $params));
    }
}

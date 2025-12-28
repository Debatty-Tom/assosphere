<?php

namespace App\Hiker\Resources\Users\Nodes;

use App\HasOrganization;
use App\Models\OrganizationUser;
use Hiker\Tracks\Node;
use Hiker\Tracks\Nodes\Runnable;
use Hiker\Tracks\Trips\Trip;

class PrepareUser extends Node implements Runnable
{
    use HasOrganization;

    public function execute(Trip $trip): void
    {
        $model = $trip->resource()->model();

        $this->set('name', $model->name);
        $this->set('email', $model->email);
        $this->set('password', '');
    }
}

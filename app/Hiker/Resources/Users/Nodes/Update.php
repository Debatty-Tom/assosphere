<?php

namespace App\Hiker\Resources\Users\Nodes;

use App\Support\HasOrganization;
use Hiker\Tracks\Node;
use Hiker\Tracks\Nodes\Saveable;
use Hiker\Tracks\Trips\Trip;

class Update extends Node implements Saveable
{
    use HasOrganization;

    protected $model;
    protected $organizationUser;

    /**
     * Run the saveable node
     *
     * @param \Hiker\Tracks\Trips\Trip $trip
     * @return void
     */
    public function execute(Trip $trip): void
    {
        $bag = $trip->baggage();

        $this->model = $trip->resource()->modelOrNew();
        $this->model->name = $bag->name;
        $this->model->email = $bag->email;
        $this->model->password = $bag->password ?? $this->model->password;

        $this->model->save();

        if ($bag->role) {
            $this->editOrganizationUser($this->model->id, $bag->role);
        }
    }

    public function model()
    {
        return $this->model;
    }

    protected function editOrganizationUser(int $userId, int $roleId): void
    {
        $this->organizationUser = $this->getCurrentOrganization()
            ->users()
            ->withPivot('role_id')
            ->find($userId);
        $this->organizationUser->pivot->role_id = $roleId;
        $this->organizationUser->pivot->save();
    }
}

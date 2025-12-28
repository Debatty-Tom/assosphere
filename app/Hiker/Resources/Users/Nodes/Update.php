<?php

namespace App\Hiker\Resources\Users\Nodes;

use App\HasOrganization;
use App\Models\OrganizationUser;
use App\Models\User;
use Hiker\Tracks\Node;
use Hiker\Tracks\Nodes\Runnable;
use Hiker\Tracks\Nodes\Saveable;
use Hiker\Tracks\Trips\Trip;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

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
        $this->organizationUser = $this->model->organizationUsers()->where('user_id', $userId)->first();
        $this->organizationUser->role_id = $roleId;
        $this->organizationUser->save();
    }
}

<?php

namespace App\Hiker\Resources\Users\Nodes;

use App\Models\OrganizationUser;
use App\Models\User;
use App\Support\HasOrganization;
use Hiker\Tracks\Node;
use Hiker\Tracks\Nodes\Saveable;
use Hiker\Tracks\Trips\Trip;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class Save extends Node implements Saveable
{
    use HasOrganization;

    protected $model;

    /**
     * Run the saveable node
     *
     * @param \Hiker\Tracks\Trips\Trip $trip
     * @return void
     */
    public function execute(Trip $trip): void
    {
        $bag = $trip->baggage();
        $user = User::where('email', $bag->email)->first();
        $organization_id = $this->getCurrentOrganization()->id;

        if ($user) {
            $this->newOrganizationUser($user->id, $bag->role, $organization_id);

            $bag->setAttribute('user_id', $user->id);

            return;
        }

        $this->model = $trip->resource()->modelOrNew();

        $this->model->name = $bag->name;
        $this->model->email = $bag->email;
        $this->model->email_verified_at = null;
        $this->model->current_organization_id = $organization_id;
        $this->model->default_organization_id = $organization_id;
        $this->model->password = Hash::make(Str::password());
        $this->model->remember_token = Str::random(10);

        $this->model->save();

        $bag->setAttribute('new_user_id', $this->model->id);

        $this->newOrganizationUser($this->model->id, $bag->role, $organization_id);
    }

    public function model()
    {
        return $this->model;
    }

    protected function newOrganizationUser(int $userId, int $roleId, int $organization_id): void
    {
        OrganizationUser::create([
            'user_id' => $userId,
            'organization_id' => $organization_id,
            'role_id' => $roleId,
        ]);
    }
}


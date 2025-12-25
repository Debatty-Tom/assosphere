<?php

namespace App;

use App\Models\Organization;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;

trait HasOrganization
{
    public function getUserOrganizations(): Collection
    {
        return Organization::where('user_id', Auth::id())->get();
    }
    public function getCurrentOrganization(): Organization
    {
        return Auth::user()->organizations()->first();
    }
}

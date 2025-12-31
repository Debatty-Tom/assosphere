<?php

namespace App;

use App\Models\Organization;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;

trait HasOrganization
{
    public function getUserOrganizations(): Collection
    {
        return Auth::user()->organizations;
    }
    public function getCurrentOrganization(): Organization
    {
        return Auth::user()->currentOrganization;
    }
}

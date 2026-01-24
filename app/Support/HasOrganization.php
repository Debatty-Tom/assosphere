<?php

namespace App\Support;

use App\Models\Organization;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;

trait HasOrganization
{
    use HasProjectEdition;
    public function getUserOrganizations(): Collection
    {
        return Auth::user()->organizations;
    }

    public function setCurrentOrganization($value)
    {
        $user = auth()->user();

        abort_unless(
            $user->organizations()->whereKey($value)->exists(),
            403
        );

        $user->update([
            'current_organization_id' => $value,
        ]);
    }

    public function getCurrentOrganization(): Organization
    {
        return Auth::user()->currentOrganization;
    }

    protected function getOrganizationProjects(): array
    {
        $projects = [];

        foreach ($this->getCurrentOrganization()->projects as $project) {
            $projects[$project->id] = $project->name;
        }

        return $projects;
    }

    protected function getOrganizationProjectEditions(): array
    {
        $projectEditions = [];

        foreach ($this->getCurrentOrganization()->projects as $project) {
            foreach ($project->projectEditions as $edition) {
                $projectEditions[$edition->id] = $this->getProjectEditionName($edition);
            }
        }

        return $projectEditions;
    }

    protected function getOrganizationUsers(): array
    {
        $users = [];

        foreach ($this->getCurrentOrganization()->users as $user) {
            $users[$user->id] = $user->name;
        }

        return $users;
    }

    protected function getOrganizationStockCategories(): array
    {
        $categories = [];

        foreach ($this->getCurrentOrganization()->stockCategories as $category) {
            $categories[$category->id] = $category->name;
        }

        return $categories;
    }
}

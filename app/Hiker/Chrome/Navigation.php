<?php

namespace App\Hiker\Chrome;

use App\HasOrganization;
use App\Hiker\Resources\Files\File;
use App\Hiker\Resources\Notes\Note;
use App\Hiker\Resources\Organizations\Organization;
use App\Hiker\Resources\Projects\Project;
use App\Hiker\Resources\Roles\Role;
use App\Hiker\Resources\Speakers\Speaker;
use App\Hiker\Resources\Stocks\Stock;
use App\Hiker\Resources\Tasks\Task;
use App\Hiker\Resources\Users\User;
use Hiker\Components\Navigation\Group;
use Hiker\Components\Navigation\Link;
use Hiker\Components\Navigation\NavigationConstructor;

class Navigation extends NavigationConstructor
{
    use HasOrganization;

    /**
     * Return the navigation items
     *
     * @return array
     */
    protected function items(): array
    {
        return [
            $this->dashboard(),
            $this->search(),
            $this->organizationPicker(),
            Group::make()
                ->title('Administration')
                ->links([
                    Link::make('User management')
                        ->icon('users')
                        ->dropdown([
                            Link::resource(User::class),
                            Link::resource(Role::class),
                        ])
                ]),
            Group::make()
                ->links([
                    Link::resource(Speaker::class),
//                    Link::resource(Organization::class),
                    Link::resource(Note::class),
                    Link::resource(Project::class),
                    Link::resource(Stock::class),
                    Link::resource(File::class),
                    Link::resource(Task::class)
                ]),
        ];
    }

    /**
     * Return the sticky navigation items
     *
     * @return array
     */
    protected function sticky(): array
    {
        return [
            //
        ];
    }

    protected function organizationPicker()
    {
        return Group::make()
            ->links([
                Link::make('Organizations')
                    ->icon('users')
                    ->dropdown($this->getOrganizationsLinks())
            ]);
    }

    protected function getOrganizationsLinks(): array
    {
        $links = [];

        foreach ($this->getUserOrganizations() as $organization) {
            $links[] = Link::make(
                $organization->name,
            )
                ->activity('dashboard')
                ->flow(new Organization, 'switch')
                ->data(['organization' => $organization]);
        };

        return $links;
    }
}

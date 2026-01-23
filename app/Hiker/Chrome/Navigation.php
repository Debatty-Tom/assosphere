<?php

namespace App\Hiker\Chrome;

use App\Hiker\Resources\Files\File;
use App\Hiker\Resources\Notes\Note;
use App\Hiker\Resources\Organizations\Organization;
use App\Hiker\Resources\Projects\Project;
use App\Hiker\Resources\Roles\Role;
use App\Hiker\Resources\Speakers\Speaker;
use App\Hiker\Resources\Stocks\Stock;
use App\Hiker\Resources\Tasks\Task;
use App\Hiker\Resources\Users\User;
use App\Support\HasOrganization;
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
            Group::make()
                ->title(__('navigation.admin'))
                ->links([
                    Link::make(__('navigation.users'))
                        ->icon('users')
                        ->dropdown([
                            Link::resource(User::class),
                            Link::resource(Role::class),
                        ])
                ]),
            Group::make()
                ->title(__('navigation.user'))
                ->links([
                    Link::resource(Note::class, 'userIndex')->label(__('navigation.user_notes')),
                    Link::resource(Task::class, 'userIndex')->label(__('navigation.user_tasks'))
                ]),
            Group::make()
                ->title(__('navigation.pages'))
                ->links([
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
}

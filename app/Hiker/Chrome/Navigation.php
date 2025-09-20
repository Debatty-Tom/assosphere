<?php

namespace App\Hiker\Chrome;

use App\Hiker\Resources\Articles\Article;
use App\Hiker\Resources\Roles\Role;
use App\Hiker\Resources\Speakers\Speaker;
use App\Hiker\Resources\Talks\Talk;
use App\Hiker\Resources\Users\User;
use Hiker\Components\Chrome\SearchBtn;
use Hiker\Components\Icon\Icon;
use Hiker\Components\Navigation\Group;
use Hiker\Components\Navigation\Link;
use Hiker\Components\Navigation\NavigationConstructor;

class Navigation extends NavigationConstructor
{

    /**
     * Return the navigation items
     *
     * @return array
     */
    protected function items() : array
    {
        return [
            $this->dashboard(),
            $this->search(),
            Group::make()
                ->title('Event')
                ->links([
                    Link::resource(Speaker::class),
                    Link::resource(Talk::class),
                ]),
            Group::make()
                ->title('Website')
                ->links([
                    Link::resource(Article::class),
                ]),
            Group::make()
                ->title('Administration')
                ->links([
                    Link::make('User management')
                        ->icon('users')
                        ->dropdown([
                            Link::resource(User::class),
                            Link::resource(Role::class),
                        ])
                ])
        ];
    }

    /**
     * Return the sticky navigation items
     *
     * @return array
     */
    protected function sticky() : array
    {
        return [
            //
        ];
    }

}

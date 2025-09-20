<?php

namespace App\Hiker\Chrome;

use App\Hiker\Resources\Speakers\Speaker;
use App\Hiker\Resources\Talks\Talk;
use App\Hiker\Resources\Users\User;
use Hiker\Components\Search\SearchItem;
use Hiker\Components\Search\SearchContext;
use Hiker\Components\Search\SearchConstructor;

class Search extends SearchConstructor
{
    /**
     * Return the search contexts
     */
    protected function contexts() : array
    {
        return [
            SearchContext::make('*', 'Everything')
                ->default()
                ->resources([
                    Talk::class,
                    Speaker::class,
                    User::class,
                ]),

            SearchContext::make('talks', 'Talks')
                ->resource(Talk::class),

            SearchContext::make('speakers', 'Speakers')
                ->resource(Speaker::class),

            SearchContext::make('users', 'Users')
                ->resource(User::class),
        ];
    }
}

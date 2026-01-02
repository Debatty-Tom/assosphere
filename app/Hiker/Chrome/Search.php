<?php

namespace App\Hiker\Chrome;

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
                ->resources([]),

//            SearchContext::make('talks', 'Talks')
//                ->resource(Talk::class),
//
//            SearchContext::make('speakers', 'Speakers')
//                ->resource(Speaker::class),
//
//            SearchContext::make('users', 'Users')
//                ->resource(User::class),
        ];
    }
}

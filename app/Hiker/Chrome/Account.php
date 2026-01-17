<?php

namespace App\Hiker\Chrome;

use App\Hiker\Resources\Users\User;
use App\Models\Role;
use App\Support\HasOrganization;
use Hiker\Components\Navigation\Help;
use Hiker\Components\Navigation\Link;
use Hiker\Components\Dropdown\Section;
use Hiker\Components\Dropdown\Dropdown;
use Hiker\Components\Account\AccountConstructor;
use Hiker\Views\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class Account extends AccountConstructor
{
    use HasOrganization;
    /**
     * Return the account's image
     */
    protected function image(): string
    {
        return Storage::url('users/user-1.webp');
    }

    /**
     * Return optional extra information to append to the username
     */
    protected function subtitle() : ?string
    {
        $user = $this->user();
        return $user->organizations()->first()->pivot->role->name;
    }

    /**
     * Return the Account Menu Sections.
     */
    protected function dropdown(): Component
    {
        return Dropdown::make([
            Section::make()
                ->title(__('navigation.account'))
                ->components([
                    Link::make(__('navigation.profile'), '')->read(app(User::class)->setModel($this->user())),
                    Link::make(__('navigation.settings')),
                    Help::make(__('navigation.support'))->icon('help'),
                ]),
            Section::make()
                ->components([
                    Link::make('Log out')
                        ->icon('exit-logout')
                        ->route('auth.logout')
                        ->method('post'),
                ]),
        ]);
    }
}

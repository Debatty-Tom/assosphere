<?php

namespace App\Hiker\Chrome;

use App\Models\Role;
use Hiker\Components\Navigation\Link;
use Hiker\Components\Dropdown\Section;
use Hiker\Components\Dropdown\Dropdown;
use Hiker\Components\Account\AccountConstructor;
use Hiker\Views\Component;
use Illuminate\Support\Facades\Storage;

class Account extends AccountConstructor
{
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
                ->title('My account')
                ->components([
                    Link::make('Change role')
                        ->dropdown($this->getRoles()),
                    Link::make('Dropdown link')
                        ->dropdown([
                            Section::make()
                                ->components([
                                    Link::make('My account & profile'),
                                    Link::make('Settings'),
                                    Link::make('Help & Feedback'),
                                    Link::make('Dropdown link')
                                        ->dropdown([
                                            Section::make()
                                                ->components([
                                                    Link::make('My account & profile'),
                                                    Link::make('Settings'),
                                                    Link::make('Help & Feedback'),
                                                    Link::make('Dropdown link')
                                                        ->icon('document-add-alt')
                                                        ->dropdown([
                                                            Section::make()
                                                                ->components([
                                                                    Link::make('My account & profile'),
                                                                    Link::make('Settings'),
                                                                    Link::make('Help & Feedback'),
                                                                ]),
                                                        ]),
                                                ]),
                                        ]),
                                ]),
                        ]),
                    Link::make('My account & profile'),
                    Link::make('Settings'),
                    Link::make('Help & Feedback'),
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

    protected function getRoles(): array
    {
        return Role::all()->map(function (Role $role) {
            return Link::make($role->name)
                ->when(auth()->user()->role_id === $role->id, function (Link $link) {
                    $link->icon('checkmark')->modifiers('active');
                });
        })->toArray();
    }

}

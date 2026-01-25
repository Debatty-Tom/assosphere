<?php

namespace App\Hiker\Chrome;

use App\Hiker\Resources\Users\User;
use App\Models\Role;
use App\Support\HasOrganization;
use Hiker\Components\Icon\Icon;
use Hiker\Components\Navigation\Group;
use Hiker\Components\Navigation\Help;
use Hiker\Components\Navigation\Link;
use Hiker\Components\Dropdown\Section;
use Hiker\Components\Dropdown\Dropdown;
use Hiker\Components\Account\AccountConstructor;
use Hiker\Components\Text\Modifiers\TextStyle;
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

        return $user->currentOrganization()->first()->name;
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
                    $this->organizationPicker(),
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

    protected function organizationPicker()
    {
        return Link::make('Organizations')
                    ->icon('menu')
                    ->dropdown($this->getOrganizationsLinks());
    }

    protected function getOrganizationsLinks(): array
    {
        $links = [];

        foreach ($this->getUserOrganizations() as $organization) {
            $icon = $this->getCurrentOrganization()->id === $organization->id;

            $links[] = Link::make(
                $organization->name,
            )
                ->activity('dashboard')
                ->profile('organizations')
                ->data(['profile' => $organization->id])
                ->modifier($icon ? TextStyle::Bold : '')
                ->icon(
                    Icon::make('')
                        ->color($icon ? 'black' : 'transparent')
                );
        };

        return $links;
    }
}

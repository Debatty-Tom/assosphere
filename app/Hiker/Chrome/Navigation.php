<?php

namespace App\Hiker\Chrome;

use App\Hiker\Resources\Articles\Article;
use App\Hiker\Resources\Files\File;
use App\Hiker\Resources\Notes\Note;
use App\Hiker\Resources\Organizations\Organization;
use App\Hiker\Resources\Organizations\OrganizationFlows;
use App\Hiker\Resources\Projects\Project;
use App\Hiker\Resources\Roles\Role;
use App\Hiker\Resources\Speakers\Speaker;
use App\Hiker\Resources\StockCategories\StockCategory;
use App\Hiker\Resources\StockItems\StockItem;
use App\Hiker\Resources\StockLocations\StockLocation;
use App\Hiker\Resources\Talks\Talk;
use App\Hiker\Resources\Users\User;
use Hiker\Components\Chrome\SearchBtn;
use Hiker\Components\Dropdown\Dropdown;
use Hiker\Components\Dropdown\Section;
use Hiker\Components\Fields\Select\Select;
use Hiker\Components\Icon\Icon;
use Hiker\Components\Navigation\Group;
use Hiker\Components\Navigation\Link;
use Hiker\Components\Navigation\NavigationConstructor;
use Illuminate\Support\Facades\Log;

class Navigation extends NavigationConstructor
{
    public array $organizationsNames = [];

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
                ->links([
                    Link::resource(Speaker::class),
//                    Link::resource(Talk::class),
//                    Link::resource(Organization::class),
                    Link::resource(Note::class),
                    Link::resource(Project::class),
                    Link::make('Stock')
                        ->icon('users')
                        ->dropdown([
                            Link::resource(StockItem::class),
                            Link::resource(StockCategory::class),
                            Link::resource(StockLocation::class),
                        ]),
                    Link::resource(File::class)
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

    public function getOrganizationsNames(): array
    {
        $organizations = \App\Models\Organization::all();
        $names = [];
        foreach ($organizations as $organization) {
            $value = $organization->name;
            $names[$value] = $value;
        }
        return $names;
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
        return Select::make('Organizations', 'organization')
            ->placeholder('Select an organization')
            ->rules(['required'])
            ->options($this->getOrganizationsNames());
    }

}

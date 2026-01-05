<?php

namespace App\Hiker\Resources\Users;

use App\Models\OrganizationUser;
use App\Models\Role;
use Hiker\Resource;
use Hiker\Components\Icon\Icon;
use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Contracts\Database\Eloquent\Builder;

class User extends Resource
{
    /**
     * Get the resource singular display label
     */
    public static function singularLabel(): string
    {
        return __('resources.users.singular');
    }

    /**
     * Get the resource plural display label
     */
    public static function pluralLabel(): string
    {
        return __('resources.users.plural');
    }

    /**
     * Get the resource's default icon
     */
    public static function icon(): Icon
    {
        return Icon::make('user');
    }

    /**
     * Get the full list of available columns for display
     */
    public static function getAvailableColumns(): array
    {
        return [
            Attributes\Name::class,
            Attributes\Email::class,
            Attributes\Role::class,
            Attribute::make('id', 'ID', function ($resource) {
                return Text::make($resource->id);
            }),
        ];
    }

    /**
     * Get the columns to be displayed by default
     */
    public static function getDefaultColumns(): array
    {
        return [ 'id', 'name', 'email', 'role'];
    }

    /**
     * Get the default order by config
     */
    public static function getDefaultOrderColumn(): string
    {
        return 'name';
    }

    /**
     * Prepare an Index Query for the resource.
     */
    public static function searchQuery(Builder $query, $terms): Builder
    {
        return $query->where('name', 'LIKE', '%'.$terms.'%')
            ->orWhere('email', 'LIKE', '%'.$terms.'%');
    }

    /**
     * Get the component to use when displaying quick search results
     */
    public function searchResultComponent(string $search): Component
    {
        return parent::searchResultComponent($search)
            ->label($this->model()->name)
            ->secondary($this->model()->email);
    }

    public function roleForOrganization(int $organizationId): ?Role
    {
        return $this->model()
            ->organizations()
            ->where('organization_id', $organizationId)
            ->first()
            ->pivot->role;
    }
}

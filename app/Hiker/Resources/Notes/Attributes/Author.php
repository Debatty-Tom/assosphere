<?php

namespace App\Hiker\Resources\Notes\Attributes;

use App\Models\User;
use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;

class Author extends Attribute
{
    public $key = 'author';

    public function title(): string
    {
        return __('attributes.notes.author');
    }

    public function component($resource): Component
    {
        return Text::make($this->getAuthorName($resource));
    }

    public function orderQuery(Builder $query, string $direction): Builder
    {
        return $query->orderBy('author_id', $direction);
    }

    protected function getAuthorName($resource)
    {
        return User::find($resource->author_id)->name;
    }
}

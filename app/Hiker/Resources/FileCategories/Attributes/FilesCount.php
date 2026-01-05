<?php

namespace App\Hiker\Resources\FileCategories\Attributes;

use App\Support\HasOrganization;
use Hiker\Components\Text\Text;
use Hiker\Structures\Archive\Attribute;
use Hiker\Views\Component;
use Illuminate\Database\Eloquent\Builder;

class FilesCount extends Attribute
{
    use HasOrganization;

    public $key = 'files_count';

    public bool $orderable = false;

    public function title(): string
    {
        return __('attributes.file_category.count');
    }

    public function eagerLoad(Builder $query): void
    {
        $query->withCount([
            'files' => fn ($q) => $q->forOrganization($this->getCurrentOrganization()->id),
        ]);
    }

    public function component($resource): Component
    {
        return Text::make($resource->files_count ?? null);
    }
}

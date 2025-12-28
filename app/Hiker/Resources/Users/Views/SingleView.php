<?php

namespace App\Hiker\Resources\Users\Views;

use App\HasOrganization;
use Hiker\Components\Btn\Btn;
use Hiker\Components\Header\Header;
use Hiker\Components\Layouts\Layout;
use Hiker\Nodes\ResourceTemplate;
use Hiker\Tracks\Trips\Trip;
use Hiker\Components\Text\Text;
use Illuminate\Support\Facades\Storage;
use Hiker\Components\Navigation\Link;
use Hiker\Components\Dropdown\Section;
use Hiker\Components\Badge\Badge;
use App\Models\User;

class SingleView extends ResourceTemplate
{
    use HasOrganization;

    /**
     * Return the tab label
     */
    public function label(): string
    {
        return $this->resource->model()->name;
    }

    /**
     * Return the template's components
     */
    public function components(Trip $trip): array
    {
        $user = $this->resource->model();

        return [
            Layout::make([
                Header::make()
                    ->image(Storage::url('users/user-1.webp'))
                    ->title($user->name)
                    ->extras([
                        $this->roleField(),
                        Text::make('Some caption')->icon('award'),
                        Text::make('Some other caption')->icon('user')
                    ])
                    ->badges([
                        Badge::make()
                            ->label('Some tag')
                            ->modifiers(['purple', 'pill']),
                    ])
                    ->actions([
                        Btn::make()
                            ->label('Print')
                            ->icon('printer'),
                        Btn::make()
                            ->flow($this->resource, 'edit')
                            ->icon('pencil')
                    ])
            ])
        ];
    }

    protected function roleField(): Text
    {
        $role = $this->resource->roleForOrganization($this->getCurrentOrganization()->id);

        return Text::make($role->name)->icon('shield');
    }
}

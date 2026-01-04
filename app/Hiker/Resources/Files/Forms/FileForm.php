<?php

namespace App\Hiker\Resources\Files\Forms;

use App\Hiker\Resources\FileCategories\FileCategory;
use App\Support\HasOrganization;
use Hiker\Components\Btn\Btn;
use Hiker\Components\Editor\Step;
use Hiker\Components\Fields\Field;
use Hiker\Components\Fields\File\File;
use Hiker\Components\Fields\Select\Select;
use Hiker\Components\Fields\Text\Text;
use Hiker\Components\Fields\Textarea\Textarea;
use Hiker\Nodes\Form;
use Hiker\Tracks\Baggage;

class FileForm extends Form
{
    use HasOrganization;
    /**
     * Get the form's subject line
     */
    public function subject(): string
    {
        return 'file';
    }

    /**
     * Get the form's steps
     */
    public function steps(Baggage $bag): array
    {
        return [
            Step::make('First step', 'step_one')
                ->fields([
                    Text::make('Nom', 'name')
                        ->help('Ne spécifiez pas l\'extension. Laissez vide pour utiliser le nom actuel du fichier.'),
                    $this->categoryField(),
                    File::make('Fichier', 'src')
                        ->disk('local')
                        ->path('temp/'),
                    Textarea::make('Description', 'description'),
                ])
        ];
    }

    protected function getCategories(): array
    {
        return $this->getCurrentOrganization()->fileCategories()->pluck('name', 'id')->toArray();
    }

    protected function categoryField(): Field|Btn
    {
        $categories = $this->getCategories();

        if (empty($categories)){
            return Btn::make()->draft(new FileCategory)->label('new category');
        }

        return Select::make('Category', 'category')
            ->options($categories);
    }
}

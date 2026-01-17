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
        return __('forms.files.step');
    }

    /**
     * Get the form's steps
     */
    public function steps(Baggage $bag): array
    {
        return [
            Step::make($this->subject(), 'step_one')
                ->fields([
                    Text::make(__('forms.files.name.title'), 'name')
                        ->help(__('forms.files.name.help'))
                        ->rules(['required']),
                    $this->categoryField(),
                    File::make(__('forms.files.file'), 'src')
                        ->disk('local')
                        ->path('temp/')
                        ->rules(['required']),
                    Textarea::make(__('forms.files.name.description'), 'description')
                        ->rules(['required']),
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
            return Btn::make()->draft(new FileCategory)->label(__('forms.files.category.new'));
        }

        return Select::make(__('forms.files.category.title'), 'category')
            ->placeholder(__('forms.files.category.select'))
            ->options($categories)
            ->rules(['required']);
    }
}

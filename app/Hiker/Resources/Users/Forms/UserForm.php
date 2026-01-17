<?php

namespace App\Hiker\Resources\Users\Forms;

use App\Support\HasUserForm;
use Hiker\Components\Editor\Step;
use Hiker\Components\Fields\Text\Text;
use Hiker\Nodes\Form;
use Hiker\Tracks\Baggage;

class UserForm extends Form
{
    use HasUserForm;

    /**
     * Get the form's subject line
     *
     * @return string
     */
    public function subject()
    {
        return __('forms.users.form.step');
    }

    /**
     * Get the form's steps
     *
     * @param \Hiker\Tracks\Baggage $bag
     * @return array
     */
    public function steps(Baggage $bag)
    {
        return [
            Step::make($this->subject(), 'user')
                ->description(__('forms.users.form.description'))
                ->fields([
                    Text::make(__('forms.users.form.name.title'), 'name')
                        ->placeholder(__('forms.users.form.name.placeholder'))
                        ->rules(['required']),
                    Text::make(__('forms.users.form.email.title'), 'email')
                        ->icon('mail')
                        ->placeholder(__('forms.users.form.email.placeholder'))
                        ->rules(['required']),
                    $this->getRolesField($bag),
                ]),
        ];
    }
}

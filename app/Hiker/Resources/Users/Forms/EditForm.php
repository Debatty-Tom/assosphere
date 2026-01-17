<?php

namespace App\Hiker\Resources\Users\Forms;

use App\Support\HasUserForm;
use Hiker\Components\Editor\Step;
use Hiker\Components\Fields\Password\Password;
use Hiker\Components\Fields\Text\Text;
use Hiker\Nodes\Form;
use Hiker\Tracks\Baggage;
use Illuminate\Validation\Rules\Password as PasswordRule;

class EditForm extends Form
{
    use HasUserForm;

    /**
     * Get the form's subject line
     *
     * @return string
     */
    public function subject()
    {
        return __('forms.users.user_form.step');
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
                ->fields([
                    Text::make(__('forms.users.user_form.name.title'), 'name')
                        ->placeholder(__('forms.users.user_form.name.placeholder'))
                        ->rules(['required']),
                    Text::make(__('forms.users.user_form.email.title'), 'email')
                        ->icon('mail')
                        ->placeholder(__('forms.users.user_form.email.placeholder'))
                        ->rules(['required']),
                    Password::make(__('forms.users.user_form.password'), 'password')
                        ->rules([PasswordRule::sometimes(), 'Nullable']),
                    $this->getRolesField($bag),
                ]),
        ];
    }
}

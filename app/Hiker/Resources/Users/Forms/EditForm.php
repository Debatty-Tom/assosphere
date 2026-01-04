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
        return 'New user';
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
            Step::make('Step 1', 'user')
                ->fields([
                    Text::make('Name', 'name')
                        ->placeholder('Name'),
                    Text::make('E-mail address', 'email')
                        ->icon('mail')
                        ->placeholder('E-mail'),
                    Password::make('Password', 'password')
                        ->rules([PasswordRule::sometimes()]),
                    $this->getRolesField(edit: true),
                ]),
        ];
    }
}

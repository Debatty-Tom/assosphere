<?php

namespace App\Hiker\Resources\Users\Forms;

use Hiker\Components\Editor\Step;
use Hiker\Components\Fields\Password\Password;
use Hiker\Components\Fields\Text\Text;
use Hiker\Nodes\Form;
use Hiker\Tracks\Baggage;
use Illuminate\Validation\Rules\Password as PasswordRule;

class UserForm extends Form
{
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
                ->description('Non quis eiusmod qui enim ad ea laboris irure aliqua irure officia fugiat nisi.')
                ->fields([
                    Text::make('Name', 'name')
                        ->placeholder('Name'),
                    Text::make('E-mail address', 'email')
                        ->icon('mail')
                        ->placeholder('E-mail'),
                    Password::make('Password', 'password')
                        ->placeholder('Password')
                        ->rules(['required', PasswordRule::defaults()]),
                ]),
            Step::make('Step 2', 'two')
                ->fields([
                    Text::make('Another input', 'another_input')
                        ->placeholder('Something'),
                    Text::make('And another input', 'another_input2')
                        ->placeholder('Something else'),
                ]),
        ];
    }
}

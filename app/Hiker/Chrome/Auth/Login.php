<?php

namespace App\Hiker\Chrome\Auth;

use Hiker\Components\Fields\Password\Password;
use Hiker\Components\Auth\Login\LoginConstructor;
use Hiker\Components\Fields\Text\Text;
use Hiker\Components\Text\Text as DisplayText;

class Login extends LoginConstructor
{
    /**
     * Get the login fields
     */
    public function getFields(): array
    {
        return [
            Text::make('E-mail address', 'email')
                ->placeholder('Enter e-mail')
                ->setValue('test@example.com'),
            Password::make('Password', 'password')
                ->placeholder('Enter password')
                ->setValue('test')
        ];     
    }
}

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
                ->description('Create a new user will send an email to invite the new user to change the password')
                ->fields([
                    Text::make('Name', 'name')
                        ->placeholder('Name'),
                    Text::make('E-mail address', 'email')
                        ->icon('mail')
                        ->placeholder('E-mail'),
                    $this->getRolesField(['required']),
                ]),
        ];
    }
}

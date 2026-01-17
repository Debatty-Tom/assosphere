<?php

namespace App\Hiker\Chrome;

use Hiker\Components\Support\SupportConstructor;

class Support extends SupportConstructor
{
    /**
     * Return the support requests recipients email addresses
     */
    protected function getRecipients(): array
    {
        return [
            'tom.debatty@hotmail.be',
        ];
    }
}

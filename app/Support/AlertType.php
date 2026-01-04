<?php

namespace App\Support;

enum AlertType: string
{
    case ProjectEdition = 'Project edition';
    case Expiration = 'Expiration';
    case Item = 'Item';
}

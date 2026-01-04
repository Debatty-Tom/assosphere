<?php

namespace App\Support;

enum TaskSatus: string
{
    case Pending = 'Pending';
    case Completed = 'Completed';
}

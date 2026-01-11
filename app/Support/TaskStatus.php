<?php

namespace App\Support;

enum TaskStatus: string
{
    case Pending = 'Pending';
    case Completed = 'Completed';

    public function getTranslatedStatus():string
    {
        return match ($this) {
            self::Pending => __('utils.task_status.pending'),
            self::Completed => __('utils.task_status.completed'),
        };
    }

    public function getStatusColor():string
    {
        return match ($this) {
            self::Pending => 'red',
            self::Completed => 'green',
        };
    }
}

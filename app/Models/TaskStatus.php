<?php
namespace App\Models;

enum TaskStatus: string
{
    case Pending = 'pending';
    case InProgress = 'in_progress';
    case Completed = 'completed';

    public static function values(): array
    {
        return array_map(fn(self $status) => $status->value, self::cases());
    }
}

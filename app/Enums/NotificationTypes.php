<?php

namespace App\Enums;

enum NotificationTypes: string
{
    case INFO = 'info';
    case SUCCESS = 'success';
    case WARNING = 'warning';
    case ERROR = 'error';
    case SYSTEM = 'system';
}

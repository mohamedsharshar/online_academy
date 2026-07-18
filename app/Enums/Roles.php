<?php

namespace App\Enums;

enum Roles: string
{
    case SUPER_ADMIN = 'super_admin';
    case ADMIN = 'admin';
    case TEACHER = 'teacher';
    case STUDENT = 'student';
    case MODERATOR = 'moderator';
    case CONTENT_MANAGER = 'content_manager';
    case SUPPORT = 'support';

    public function label(): string
    {
        return match ($this) {
            self::SUPER_ADMIN => 'Super Admin',
            self::ADMIN => 'Admin',
            self::TEACHER => 'Teacher',
            self::STUDENT => 'Student',
            self::MODERATOR => 'Moderator',
            self::CONTENT_MANAGER => 'Content Manager',
            self::SUPPORT => 'Support',
        };
    }
}

<?php

namespace App\Enums;

enum Permissions: string
{
    case VIEW_DASHBOARD = 'view_dashboard';
    case MANAGE_USERS = 'manage_users';
    case MANAGE_COURSES = 'manage_courses';
    case VIEW_COURSES = 'view_courses';
}

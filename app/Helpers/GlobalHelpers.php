<?php

if (!function_exists('formatCurrency')) {
    function formatCurrency($amount, $currency = 'USD')
    {
        return NumberFormatter::create(app()->getLocale(), NumberFormatter::CURRENCY)->formatCurrency($amount, $currency);
    }
}

if (!function_exists('formatDate')) {
    function formatDate($date, $format = 'Y-m-d H:i:s')
    {
        return \Carbon\Carbon::parse($date)->format($format);
    }
}

if (!function_exists('getInitials')) {
    function getInitials($name)
    {
        $words = explode(' ', $name);
        if (count($words) >= 2) {
            return mb_strtoupper(mb_substr($words[0], 0, 1) . mb_substr($words[1], 0, 1));
        }
        return mb_strtoupper(mb_substr($name, 0, 2));
    }
}

if (!function_exists('formatFileSize')) {
    function formatFileSize($bytes)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= (1 << (10 * $pow));
        return round($bytes, 2) . ' ' . $units[$pow];
    }
}

if (!function_exists('currentDirection')) {
    function currentDirection()
    {
        $rtlLocales = ['ar', 'he', 'fa', 'ur'];
        return in_array(app()->getLocale(), $rtlLocales) ? 'rtl' : 'ltr';
    }
}

if (!function_exists('arabicNumbers')) {
    function arabicNumbers($string)
    {
        $western_arabic = array('0','1','2','3','4','5','6','7','8','9');
        $eastern_arabic = array('٠','١','٢','٣','٤','٥','٦','٧','٨','٩');
        return str_replace($western_arabic, $eastern_arabic, $string);
    }
}

if (!function_exists('userHasRole')) {
    function userHasRole($role)
    {
        return auth()->check() && auth()->user()->hasRole($role);
    }
}

if (!function_exists('userHasPermission')) {
    function userHasPermission($permission)
    {
        return auth()->check() && auth()->user()->hasPermissionTo($permission);
    }
}

if (!function_exists('isAdmin')) {
    function isAdmin()
    {
        return auth()->check() && (auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('admin'));
    }
}

if (!function_exists('isTeacher')) {
    function isTeacher()
    {
        return auth()->check() && auth()->user()->hasRole('teacher');
    }
}

if (!function_exists('isStudent')) {
    function isStudent()
    {
        return auth()->check() && auth()->user()->hasRole('student');
    }
}

if (!function_exists('canManage')) {
    function canManage()
    {
        return auth()->check() && (isAdmin() || auth()->user()->hasRole('content_manager') || auth()->user()->hasRole('support'));
    }
}

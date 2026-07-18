<?php

namespace App\Enums;

enum PermissionGroups: string
{
    case DASHBOARD = 'dashboard';
    case USERS = 'users';
    case ROLES = 'roles';
    case PERMISSIONS = 'permissions';
    case TEACHERS = 'teachers';
    case STUDENTS = 'students';
    case GRADES = 'grades';
    case SUBJECTS = 'subjects';
    case CATEGORIES = 'categories';
    case COURSES = 'courses';
    case LESSONS = 'lessons';
    case VIDEOS = 'videos';
    case PDFS = 'pdfs';
    case ASSIGNMENTS = 'assignments';
    case QUIZZES = 'quizzes';
    case CERTIFICATES = 'certificates';
    case ORDERS = 'orders';
    case PAYMENTS = 'payments';
    case COUPONS = 'coupons';
    case WALLET = 'wallet';
    case REVIEWS = 'reviews';
    case MESSAGES = 'messages';
    case NOTIFICATIONS = 'notifications';
    case REPORTS = 'reports';
    case ANALYTICS = 'analytics';
    case BLOGS = 'blogs';
    case FAQS = 'faqs';
    case BANNERS = 'banners';
    case CMS = 'cms';
    case SETTINGS = 'settings';
    case PROFILE = 'profile';
}

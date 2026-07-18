<?php

namespace App\Enums;

enum Permissions: string
{
    // DASHBOARD
    case DASHBOARD_VIEW = 'dashboard.view';
    case DASHBOARD_CREATE = 'dashboard.create';
    case DASHBOARD_UPDATE = 'dashboard.update';
    case DASHBOARD_DELETE = 'dashboard.delete';
    case DASHBOARD_PUBLISH = 'dashboard.publish';
    case DASHBOARD_APPROVE = 'dashboard.approve';
    case DASHBOARD_REJECT = 'dashboard.reject';
    case DASHBOARD_ARCHIVE = 'dashboard.archive';
    case DASHBOARD_RESTORE = 'dashboard.restore';
    case DASHBOARD_FORCEDELETE = 'dashboard.forcedelete';
    case DASHBOARD_EXPORT = 'dashboard.export';
    case DASHBOARD_IMPORT = 'dashboard.import';
    case DASHBOARD_ASSIGN = 'dashboard.assign';
    case DASHBOARD_VERIFY = 'dashboard.verify';
    case DASHBOARD_MANAGE = 'dashboard.manage';

    // USERS
    case USERS_VIEW = 'users.view';
    case USERS_CREATE = 'users.create';
    case USERS_UPDATE = 'users.update';
    case USERS_DELETE = 'users.delete';
    case USERS_PUBLISH = 'users.publish';
    case USERS_APPROVE = 'users.approve';
    case USERS_REJECT = 'users.reject';
    case USERS_ARCHIVE = 'users.archive';
    case USERS_RESTORE = 'users.restore';
    case USERS_FORCEDELETE = 'users.forcedelete';
    case USERS_EXPORT = 'users.export';
    case USERS_IMPORT = 'users.import';
    case USERS_ASSIGN = 'users.assign';
    case USERS_VERIFY = 'users.verify';
    case USERS_MANAGE = 'users.manage';

    // ROLES
    case ROLES_VIEW = 'roles.view';
    case ROLES_CREATE = 'roles.create';
    case ROLES_UPDATE = 'roles.update';
    case ROLES_DELETE = 'roles.delete';
    case ROLES_PUBLISH = 'roles.publish';
    case ROLES_APPROVE = 'roles.approve';
    case ROLES_REJECT = 'roles.reject';
    case ROLES_ARCHIVE = 'roles.archive';
    case ROLES_RESTORE = 'roles.restore';
    case ROLES_FORCEDELETE = 'roles.forcedelete';
    case ROLES_EXPORT = 'roles.export';
    case ROLES_IMPORT = 'roles.import';
    case ROLES_ASSIGN = 'roles.assign';
    case ROLES_VERIFY = 'roles.verify';
    case ROLES_MANAGE = 'roles.manage';

    // PERMISSIONS
    case PERMISSIONS_VIEW = 'permissions.view';
    case PERMISSIONS_CREATE = 'permissions.create';
    case PERMISSIONS_UPDATE = 'permissions.update';
    case PERMISSIONS_DELETE = 'permissions.delete';
    case PERMISSIONS_PUBLISH = 'permissions.publish';
    case PERMISSIONS_APPROVE = 'permissions.approve';
    case PERMISSIONS_REJECT = 'permissions.reject';
    case PERMISSIONS_ARCHIVE = 'permissions.archive';
    case PERMISSIONS_RESTORE = 'permissions.restore';
    case PERMISSIONS_FORCEDELETE = 'permissions.forcedelete';
    case PERMISSIONS_EXPORT = 'permissions.export';
    case PERMISSIONS_IMPORT = 'permissions.import';
    case PERMISSIONS_ASSIGN = 'permissions.assign';
    case PERMISSIONS_VERIFY = 'permissions.verify';
    case PERMISSIONS_MANAGE = 'permissions.manage';

    // TEACHERS
    case TEACHERS_VIEW = 'teachers.view';
    case TEACHERS_CREATE = 'teachers.create';
    case TEACHERS_UPDATE = 'teachers.update';
    case TEACHERS_DELETE = 'teachers.delete';
    case TEACHERS_PUBLISH = 'teachers.publish';
    case TEACHERS_APPROVE = 'teachers.approve';
    case TEACHERS_REJECT = 'teachers.reject';
    case TEACHERS_ARCHIVE = 'teachers.archive';
    case TEACHERS_RESTORE = 'teachers.restore';
    case TEACHERS_FORCEDELETE = 'teachers.forcedelete';
    case TEACHERS_EXPORT = 'teachers.export';
    case TEACHERS_IMPORT = 'teachers.import';
    case TEACHERS_ASSIGN = 'teachers.assign';
    case TEACHERS_VERIFY = 'teachers.verify';
    case TEACHERS_MANAGE = 'teachers.manage';

    // STUDENTS
    case STUDENTS_VIEW = 'students.view';
    case STUDENTS_CREATE = 'students.create';
    case STUDENTS_UPDATE = 'students.update';
    case STUDENTS_DELETE = 'students.delete';
    case STUDENTS_PUBLISH = 'students.publish';
    case STUDENTS_APPROVE = 'students.approve';
    case STUDENTS_REJECT = 'students.reject';
    case STUDENTS_ARCHIVE = 'students.archive';
    case STUDENTS_RESTORE = 'students.restore';
    case STUDENTS_FORCEDELETE = 'students.forcedelete';
    case STUDENTS_EXPORT = 'students.export';
    case STUDENTS_IMPORT = 'students.import';
    case STUDENTS_ASSIGN = 'students.assign';
    case STUDENTS_VERIFY = 'students.verify';
    case STUDENTS_MANAGE = 'students.manage';

    // GRADES
    case GRADES_VIEW = 'grades.view';
    case GRADES_CREATE = 'grades.create';
    case GRADES_UPDATE = 'grades.update';
    case GRADES_DELETE = 'grades.delete';
    case GRADES_PUBLISH = 'grades.publish';
    case GRADES_APPROVE = 'grades.approve';
    case GRADES_REJECT = 'grades.reject';
    case GRADES_ARCHIVE = 'grades.archive';
    case GRADES_RESTORE = 'grades.restore';
    case GRADES_FORCEDELETE = 'grades.forcedelete';
    case GRADES_EXPORT = 'grades.export';
    case GRADES_IMPORT = 'grades.import';
    case GRADES_ASSIGN = 'grades.assign';
    case GRADES_VERIFY = 'grades.verify';
    case GRADES_MANAGE = 'grades.manage';

    // SUBJECTS
    case SUBJECTS_VIEW = 'subjects.view';
    case SUBJECTS_CREATE = 'subjects.create';
    case SUBJECTS_UPDATE = 'subjects.update';
    case SUBJECTS_DELETE = 'subjects.delete';
    case SUBJECTS_PUBLISH = 'subjects.publish';
    case SUBJECTS_APPROVE = 'subjects.approve';
    case SUBJECTS_REJECT = 'subjects.reject';
    case SUBJECTS_ARCHIVE = 'subjects.archive';
    case SUBJECTS_RESTORE = 'subjects.restore';
    case SUBJECTS_FORCEDELETE = 'subjects.forcedelete';
    case SUBJECTS_EXPORT = 'subjects.export';
    case SUBJECTS_IMPORT = 'subjects.import';
    case SUBJECTS_ASSIGN = 'subjects.assign';
    case SUBJECTS_VERIFY = 'subjects.verify';
    case SUBJECTS_MANAGE = 'subjects.manage';

    // CATEGORIES
    case CATEGORIES_VIEW = 'categories.view';
    case CATEGORIES_CREATE = 'categories.create';
    case CATEGORIES_UPDATE = 'categories.update';
    case CATEGORIES_DELETE = 'categories.delete';
    case CATEGORIES_PUBLISH = 'categories.publish';
    case CATEGORIES_APPROVE = 'categories.approve';
    case CATEGORIES_REJECT = 'categories.reject';
    case CATEGORIES_ARCHIVE = 'categories.archive';
    case CATEGORIES_RESTORE = 'categories.restore';
    case CATEGORIES_FORCEDELETE = 'categories.forcedelete';
    case CATEGORIES_EXPORT = 'categories.export';
    case CATEGORIES_IMPORT = 'categories.import';
    case CATEGORIES_ASSIGN = 'categories.assign';
    case CATEGORIES_VERIFY = 'categories.verify';
    case CATEGORIES_MANAGE = 'categories.manage';

    // COURSES
    case COURSES_VIEW = 'courses.view';
    case COURSES_CREATE = 'courses.create';
    case COURSES_UPDATE = 'courses.update';
    case COURSES_DELETE = 'courses.delete';
    case COURSES_PUBLISH = 'courses.publish';
    case COURSES_APPROVE = 'courses.approve';
    case COURSES_REJECT = 'courses.reject';
    case COURSES_ARCHIVE = 'courses.archive';
    case COURSES_RESTORE = 'courses.restore';
    case COURSES_FORCEDELETE = 'courses.forcedelete';
    case COURSES_EXPORT = 'courses.export';
    case COURSES_IMPORT = 'courses.import';
    case COURSES_ASSIGN = 'courses.assign';
    case COURSES_VERIFY = 'courses.verify';
    case COURSES_MANAGE = 'courses.manage';

    // LESSONS
    case LESSONS_VIEW = 'lessons.view';
    case LESSONS_CREATE = 'lessons.create';
    case LESSONS_UPDATE = 'lessons.update';
    case LESSONS_DELETE = 'lessons.delete';
    case LESSONS_PUBLISH = 'lessons.publish';
    case LESSONS_APPROVE = 'lessons.approve';
    case LESSONS_REJECT = 'lessons.reject';
    case LESSONS_ARCHIVE = 'lessons.archive';
    case LESSONS_RESTORE = 'lessons.restore';
    case LESSONS_FORCEDELETE = 'lessons.forcedelete';
    case LESSONS_EXPORT = 'lessons.export';
    case LESSONS_IMPORT = 'lessons.import';
    case LESSONS_ASSIGN = 'lessons.assign';
    case LESSONS_VERIFY = 'lessons.verify';
    case LESSONS_MANAGE = 'lessons.manage';

    // VIDEOS
    case VIDEOS_VIEW = 'videos.view';
    case VIDEOS_CREATE = 'videos.create';
    case VIDEOS_UPDATE = 'videos.update';
    case VIDEOS_DELETE = 'videos.delete';
    case VIDEOS_PUBLISH = 'videos.publish';
    case VIDEOS_APPROVE = 'videos.approve';
    case VIDEOS_REJECT = 'videos.reject';
    case VIDEOS_ARCHIVE = 'videos.archive';
    case VIDEOS_RESTORE = 'videos.restore';
    case VIDEOS_FORCEDELETE = 'videos.forcedelete';
    case VIDEOS_EXPORT = 'videos.export';
    case VIDEOS_IMPORT = 'videos.import';
    case VIDEOS_ASSIGN = 'videos.assign';
    case VIDEOS_VERIFY = 'videos.verify';
    case VIDEOS_MANAGE = 'videos.manage';

    // PDFS
    case PDFS_VIEW = 'pdfs.view';
    case PDFS_CREATE = 'pdfs.create';
    case PDFS_UPDATE = 'pdfs.update';
    case PDFS_DELETE = 'pdfs.delete';
    case PDFS_PUBLISH = 'pdfs.publish';
    case PDFS_APPROVE = 'pdfs.approve';
    case PDFS_REJECT = 'pdfs.reject';
    case PDFS_ARCHIVE = 'pdfs.archive';
    case PDFS_RESTORE = 'pdfs.restore';
    case PDFS_FORCEDELETE = 'pdfs.forcedelete';
    case PDFS_EXPORT = 'pdfs.export';
    case PDFS_IMPORT = 'pdfs.import';
    case PDFS_ASSIGN = 'pdfs.assign';
    case PDFS_VERIFY = 'pdfs.verify';
    case PDFS_MANAGE = 'pdfs.manage';

    // ASSIGNMENTS
    case ASSIGNMENTS_VIEW = 'assignments.view';
    case ASSIGNMENTS_CREATE = 'assignments.create';
    case ASSIGNMENTS_UPDATE = 'assignments.update';
    case ASSIGNMENTS_DELETE = 'assignments.delete';
    case ASSIGNMENTS_PUBLISH = 'assignments.publish';
    case ASSIGNMENTS_APPROVE = 'assignments.approve';
    case ASSIGNMENTS_REJECT = 'assignments.reject';
    case ASSIGNMENTS_ARCHIVE = 'assignments.archive';
    case ASSIGNMENTS_RESTORE = 'assignments.restore';
    case ASSIGNMENTS_FORCEDELETE = 'assignments.forcedelete';
    case ASSIGNMENTS_EXPORT = 'assignments.export';
    case ASSIGNMENTS_IMPORT = 'assignments.import';
    case ASSIGNMENTS_ASSIGN = 'assignments.assign';
    case ASSIGNMENTS_VERIFY = 'assignments.verify';
    case ASSIGNMENTS_MANAGE = 'assignments.manage';

    // QUIZZES
    case QUIZZES_VIEW = 'quizzes.view';
    case QUIZZES_CREATE = 'quizzes.create';
    case QUIZZES_UPDATE = 'quizzes.update';
    case QUIZZES_DELETE = 'quizzes.delete';
    case QUIZZES_PUBLISH = 'quizzes.publish';
    case QUIZZES_APPROVE = 'quizzes.approve';
    case QUIZZES_REJECT = 'quizzes.reject';
    case QUIZZES_ARCHIVE = 'quizzes.archive';
    case QUIZZES_RESTORE = 'quizzes.restore';
    case QUIZZES_FORCEDELETE = 'quizzes.forcedelete';
    case QUIZZES_EXPORT = 'quizzes.export';
    case QUIZZES_IMPORT = 'quizzes.import';
    case QUIZZES_ASSIGN = 'quizzes.assign';
    case QUIZZES_VERIFY = 'quizzes.verify';
    case QUIZZES_MANAGE = 'quizzes.manage';

    // CERTIFICATES
    case CERTIFICATES_VIEW = 'certificates.view';
    case CERTIFICATES_CREATE = 'certificates.create';
    case CERTIFICATES_UPDATE = 'certificates.update';
    case CERTIFICATES_DELETE = 'certificates.delete';
    case CERTIFICATES_PUBLISH = 'certificates.publish';
    case CERTIFICATES_APPROVE = 'certificates.approve';
    case CERTIFICATES_REJECT = 'certificates.reject';
    case CERTIFICATES_ARCHIVE = 'certificates.archive';
    case CERTIFICATES_RESTORE = 'certificates.restore';
    case CERTIFICATES_FORCEDELETE = 'certificates.forcedelete';
    case CERTIFICATES_EXPORT = 'certificates.export';
    case CERTIFICATES_IMPORT = 'certificates.import';
    case CERTIFICATES_ASSIGN = 'certificates.assign';
    case CERTIFICATES_VERIFY = 'certificates.verify';
    case CERTIFICATES_MANAGE = 'certificates.manage';

    // ORDERS
    case ORDERS_VIEW = 'orders.view';
    case ORDERS_CREATE = 'orders.create';
    case ORDERS_UPDATE = 'orders.update';
    case ORDERS_DELETE = 'orders.delete';
    case ORDERS_PUBLISH = 'orders.publish';
    case ORDERS_APPROVE = 'orders.approve';
    case ORDERS_REJECT = 'orders.reject';
    case ORDERS_ARCHIVE = 'orders.archive';
    case ORDERS_RESTORE = 'orders.restore';
    case ORDERS_FORCEDELETE = 'orders.forcedelete';
    case ORDERS_EXPORT = 'orders.export';
    case ORDERS_IMPORT = 'orders.import';
    case ORDERS_ASSIGN = 'orders.assign';
    case ORDERS_VERIFY = 'orders.verify';
    case ORDERS_MANAGE = 'orders.manage';

    // PAYMENTS
    case PAYMENTS_VIEW = 'payments.view';
    case PAYMENTS_CREATE = 'payments.create';
    case PAYMENTS_UPDATE = 'payments.update';
    case PAYMENTS_DELETE = 'payments.delete';
    case PAYMENTS_PUBLISH = 'payments.publish';
    case PAYMENTS_APPROVE = 'payments.approve';
    case PAYMENTS_REJECT = 'payments.reject';
    case PAYMENTS_ARCHIVE = 'payments.archive';
    case PAYMENTS_RESTORE = 'payments.restore';
    case PAYMENTS_FORCEDELETE = 'payments.forcedelete';
    case PAYMENTS_EXPORT = 'payments.export';
    case PAYMENTS_IMPORT = 'payments.import';
    case PAYMENTS_ASSIGN = 'payments.assign';
    case PAYMENTS_VERIFY = 'payments.verify';
    case PAYMENTS_MANAGE = 'payments.manage';

    // COUPONS
    case COUPONS_VIEW = 'coupons.view';
    case COUPONS_CREATE = 'coupons.create';
    case COUPONS_UPDATE = 'coupons.update';
    case COUPONS_DELETE = 'coupons.delete';
    case COUPONS_PUBLISH = 'coupons.publish';
    case COUPONS_APPROVE = 'coupons.approve';
    case COUPONS_REJECT = 'coupons.reject';
    case COUPONS_ARCHIVE = 'coupons.archive';
    case COUPONS_RESTORE = 'coupons.restore';
    case COUPONS_FORCEDELETE = 'coupons.forcedelete';
    case COUPONS_EXPORT = 'coupons.export';
    case COUPONS_IMPORT = 'coupons.import';
    case COUPONS_ASSIGN = 'coupons.assign';
    case COUPONS_VERIFY = 'coupons.verify';
    case COUPONS_MANAGE = 'coupons.manage';

    // WALLET
    case WALLET_VIEW = 'wallet.view';
    case WALLET_CREATE = 'wallet.create';
    case WALLET_UPDATE = 'wallet.update';
    case WALLET_DELETE = 'wallet.delete';
    case WALLET_PUBLISH = 'wallet.publish';
    case WALLET_APPROVE = 'wallet.approve';
    case WALLET_REJECT = 'wallet.reject';
    case WALLET_ARCHIVE = 'wallet.archive';
    case WALLET_RESTORE = 'wallet.restore';
    case WALLET_FORCEDELETE = 'wallet.forcedelete';
    case WALLET_EXPORT = 'wallet.export';
    case WALLET_IMPORT = 'wallet.import';
    case WALLET_ASSIGN = 'wallet.assign';
    case WALLET_VERIFY = 'wallet.verify';
    case WALLET_MANAGE = 'wallet.manage';

    // REVIEWS
    case REVIEWS_VIEW = 'reviews.view';
    case REVIEWS_CREATE = 'reviews.create';
    case REVIEWS_UPDATE = 'reviews.update';
    case REVIEWS_DELETE = 'reviews.delete';
    case REVIEWS_PUBLISH = 'reviews.publish';
    case REVIEWS_APPROVE = 'reviews.approve';
    case REVIEWS_REJECT = 'reviews.reject';
    case REVIEWS_ARCHIVE = 'reviews.archive';
    case REVIEWS_RESTORE = 'reviews.restore';
    case REVIEWS_FORCEDELETE = 'reviews.forcedelete';
    case REVIEWS_EXPORT = 'reviews.export';
    case REVIEWS_IMPORT = 'reviews.import';
    case REVIEWS_ASSIGN = 'reviews.assign';
    case REVIEWS_VERIFY = 'reviews.verify';
    case REVIEWS_MANAGE = 'reviews.manage';

    // MESSAGES
    case MESSAGES_VIEW = 'messages.view';
    case MESSAGES_CREATE = 'messages.create';
    case MESSAGES_UPDATE = 'messages.update';
    case MESSAGES_DELETE = 'messages.delete';
    case MESSAGES_PUBLISH = 'messages.publish';
    case MESSAGES_APPROVE = 'messages.approve';
    case MESSAGES_REJECT = 'messages.reject';
    case MESSAGES_ARCHIVE = 'messages.archive';
    case MESSAGES_RESTORE = 'messages.restore';
    case MESSAGES_FORCEDELETE = 'messages.forcedelete';
    case MESSAGES_EXPORT = 'messages.export';
    case MESSAGES_IMPORT = 'messages.import';
    case MESSAGES_ASSIGN = 'messages.assign';
    case MESSAGES_VERIFY = 'messages.verify';
    case MESSAGES_MANAGE = 'messages.manage';

    // NOTIFICATIONS
    case NOTIFICATIONS_VIEW = 'notifications.view';
    case NOTIFICATIONS_CREATE = 'notifications.create';
    case NOTIFICATIONS_UPDATE = 'notifications.update';
    case NOTIFICATIONS_DELETE = 'notifications.delete';
    case NOTIFICATIONS_PUBLISH = 'notifications.publish';
    case NOTIFICATIONS_APPROVE = 'notifications.approve';
    case NOTIFICATIONS_REJECT = 'notifications.reject';
    case NOTIFICATIONS_ARCHIVE = 'notifications.archive';
    case NOTIFICATIONS_RESTORE = 'notifications.restore';
    case NOTIFICATIONS_FORCEDELETE = 'notifications.forcedelete';
    case NOTIFICATIONS_EXPORT = 'notifications.export';
    case NOTIFICATIONS_IMPORT = 'notifications.import';
    case NOTIFICATIONS_ASSIGN = 'notifications.assign';
    case NOTIFICATIONS_VERIFY = 'notifications.verify';
    case NOTIFICATIONS_MANAGE = 'notifications.manage';

    // REPORTS
    case REPORTS_VIEW = 'reports.view';
    case REPORTS_CREATE = 'reports.create';
    case REPORTS_UPDATE = 'reports.update';
    case REPORTS_DELETE = 'reports.delete';
    case REPORTS_PUBLISH = 'reports.publish';
    case REPORTS_APPROVE = 'reports.approve';
    case REPORTS_REJECT = 'reports.reject';
    case REPORTS_ARCHIVE = 'reports.archive';
    case REPORTS_RESTORE = 'reports.restore';
    case REPORTS_FORCEDELETE = 'reports.forcedelete';
    case REPORTS_EXPORT = 'reports.export';
    case REPORTS_IMPORT = 'reports.import';
    case REPORTS_ASSIGN = 'reports.assign';
    case REPORTS_VERIFY = 'reports.verify';
    case REPORTS_MANAGE = 'reports.manage';

    // ANALYTICS
    case ANALYTICS_VIEW = 'analytics.view';
    case ANALYTICS_CREATE = 'analytics.create';
    case ANALYTICS_UPDATE = 'analytics.update';
    case ANALYTICS_DELETE = 'analytics.delete';
    case ANALYTICS_PUBLISH = 'analytics.publish';
    case ANALYTICS_APPROVE = 'analytics.approve';
    case ANALYTICS_REJECT = 'analytics.reject';
    case ANALYTICS_ARCHIVE = 'analytics.archive';
    case ANALYTICS_RESTORE = 'analytics.restore';
    case ANALYTICS_FORCEDELETE = 'analytics.forcedelete';
    case ANALYTICS_EXPORT = 'analytics.export';
    case ANALYTICS_IMPORT = 'analytics.import';
    case ANALYTICS_ASSIGN = 'analytics.assign';
    case ANALYTICS_VERIFY = 'analytics.verify';
    case ANALYTICS_MANAGE = 'analytics.manage';

    // BLOGS
    case BLOGS_VIEW = 'blogs.view';
    case BLOGS_CREATE = 'blogs.create';
    case BLOGS_UPDATE = 'blogs.update';
    case BLOGS_DELETE = 'blogs.delete';
    case BLOGS_PUBLISH = 'blogs.publish';
    case BLOGS_APPROVE = 'blogs.approve';
    case BLOGS_REJECT = 'blogs.reject';
    case BLOGS_ARCHIVE = 'blogs.archive';
    case BLOGS_RESTORE = 'blogs.restore';
    case BLOGS_FORCEDELETE = 'blogs.forcedelete';
    case BLOGS_EXPORT = 'blogs.export';
    case BLOGS_IMPORT = 'blogs.import';
    case BLOGS_ASSIGN = 'blogs.assign';
    case BLOGS_VERIFY = 'blogs.verify';
    case BLOGS_MANAGE = 'blogs.manage';

    // FAQS
    case FAQS_VIEW = 'faqs.view';
    case FAQS_CREATE = 'faqs.create';
    case FAQS_UPDATE = 'faqs.update';
    case FAQS_DELETE = 'faqs.delete';
    case FAQS_PUBLISH = 'faqs.publish';
    case FAQS_APPROVE = 'faqs.approve';
    case FAQS_REJECT = 'faqs.reject';
    case FAQS_ARCHIVE = 'faqs.archive';
    case FAQS_RESTORE = 'faqs.restore';
    case FAQS_FORCEDELETE = 'faqs.forcedelete';
    case FAQS_EXPORT = 'faqs.export';
    case FAQS_IMPORT = 'faqs.import';
    case FAQS_ASSIGN = 'faqs.assign';
    case FAQS_VERIFY = 'faqs.verify';
    case FAQS_MANAGE = 'faqs.manage';

    // BANNERS
    case BANNERS_VIEW = 'banners.view';
    case BANNERS_CREATE = 'banners.create';
    case BANNERS_UPDATE = 'banners.update';
    case BANNERS_DELETE = 'banners.delete';
    case BANNERS_PUBLISH = 'banners.publish';
    case BANNERS_APPROVE = 'banners.approve';
    case BANNERS_REJECT = 'banners.reject';
    case BANNERS_ARCHIVE = 'banners.archive';
    case BANNERS_RESTORE = 'banners.restore';
    case BANNERS_FORCEDELETE = 'banners.forcedelete';
    case BANNERS_EXPORT = 'banners.export';
    case BANNERS_IMPORT = 'banners.import';
    case BANNERS_ASSIGN = 'banners.assign';
    case BANNERS_VERIFY = 'banners.verify';
    case BANNERS_MANAGE = 'banners.manage';

    // CMS
    case CMS_VIEW = 'cms.view';
    case CMS_CREATE = 'cms.create';
    case CMS_UPDATE = 'cms.update';
    case CMS_DELETE = 'cms.delete';
    case CMS_PUBLISH = 'cms.publish';
    case CMS_APPROVE = 'cms.approve';
    case CMS_REJECT = 'cms.reject';
    case CMS_ARCHIVE = 'cms.archive';
    case CMS_RESTORE = 'cms.restore';
    case CMS_FORCEDELETE = 'cms.forcedelete';
    case CMS_EXPORT = 'cms.export';
    case CMS_IMPORT = 'cms.import';
    case CMS_ASSIGN = 'cms.assign';
    case CMS_VERIFY = 'cms.verify';
    case CMS_MANAGE = 'cms.manage';

    // SETTINGS
    case SETTINGS_VIEW = 'settings.view';
    case SETTINGS_CREATE = 'settings.create';
    case SETTINGS_UPDATE = 'settings.update';
    case SETTINGS_DELETE = 'settings.delete';
    case SETTINGS_PUBLISH = 'settings.publish';
    case SETTINGS_APPROVE = 'settings.approve';
    case SETTINGS_REJECT = 'settings.reject';
    case SETTINGS_ARCHIVE = 'settings.archive';
    case SETTINGS_RESTORE = 'settings.restore';
    case SETTINGS_FORCEDELETE = 'settings.forcedelete';
    case SETTINGS_EXPORT = 'settings.export';
    case SETTINGS_IMPORT = 'settings.import';
    case SETTINGS_ASSIGN = 'settings.assign';
    case SETTINGS_VERIFY = 'settings.verify';
    case SETTINGS_MANAGE = 'settings.manage';

    // PROFILE
    case PROFILE_VIEW = 'profile.view';
    case PROFILE_CREATE = 'profile.create';
    case PROFILE_UPDATE = 'profile.update';
    case PROFILE_DELETE = 'profile.delete';
    case PROFILE_PUBLISH = 'profile.publish';
    case PROFILE_APPROVE = 'profile.approve';
    case PROFILE_REJECT = 'profile.reject';
    case PROFILE_ARCHIVE = 'profile.archive';
    case PROFILE_RESTORE = 'profile.restore';
    case PROFILE_FORCEDELETE = 'profile.forcedelete';
    case PROFILE_EXPORT = 'profile.export';
    case PROFILE_IMPORT = 'profile.import';
    case PROFILE_ASSIGN = 'profile.assign';
    case PROFILE_VERIFY = 'profile.verify';
    case PROFILE_MANAGE = 'profile.manage';

}

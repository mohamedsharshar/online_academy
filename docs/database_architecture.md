# Database Architecture Documentation

## Overview
This document outlines the complete database architecture for the Educational Platform. The database is strictly normalized (3NF) and heavily indexed to support rapid scalability, caching, and complex filtering.

## Entity Relationship (ER) Diagram

```mermaid
erDiagram
    USERS ||--o| STUDENTS : "is a"
    USERS ||--o| TEACHERS : "is a"
    USERS }|--|{ ROLES : has
    ROLES }|--|{ PERMISSIONS : has

    GRADES ||--o{ SUBJECTS : contains
    GRADES ||--o{ STUDENTS : has
    GRADES ||--o{ COURSES : filters

    CATEGORIES ||--o{ CATEGORIES : "parent of"
    CATEGORIES ||--o{ COURSES : categorizes

    TEACHERS ||--o{ COURSES : teaches
    
    COURSES ||--o{ COURSE_SECTIONS : contains
    COURSE_SECTIONS ||--o{ LESSONS : contains
    
    LESSONS ||--o| VIDEOS : "has video"
    LESSONS ||--o{ PDFS : "has pdfs"
    LESSONS ||--o{ FILES : "has files"
    
    COURSES ||--o{ QUIZZES : contains
    LESSONS ||--o| QUIZZES : "optional attached"
    QUIZZES ||--o{ QUESTIONS : has
    QUESTIONS ||--o{ QUESTION_OPTIONS : has
    
    COURSES ||--o{ ASSIGNMENTS : contains
    LESSONS ||--o| ASSIGNMENTS : "optional attached"

    STUDENTS ||--o{ ENROLLMENTS : "enrolled in"
    COURSES ||--o{ ENROLLMENTS : "has enrollments"
    
    STUDENTS ||--o{ LESSON_PROGRESS : tracks
    LESSONS ||--o{ LESSON_PROGRESS : "tracked by"

    STUDENTS ||--o{ QUIZ_ATTEMPTS : takes
    QUIZZES ||--o{ QUIZ_ATTEMPTS : "taken by"

    STUDENTS ||--o{ ASSIGNMENT_SUBMISSIONS : submits
    ASSIGNMENTS ||--o{ ASSIGNMENT_SUBMISSIONS : receives

    STUDENTS ||--o{ ORDERS : makes
    ORDERS ||--o{ ORDER_ITEMS : contains
    COURSES ||--o{ ORDER_ITEMS : "sold as"
    ORDERS ||--o{ PAYMENTS : "paid via"
    
    STUDENTS ||--o{ CERTIFICATES : earns
    COURSES ||--o{ CERTIFICATES : awards
```

## Table Dependency & Execution Diagram

To respect foreign key constraints, tables must be seeded and migrated in the following topological order:

1. **Independent Tables:** `users`, `roles`, `permissions`, `grades`, `categories`, `coupons`, `settings`, `faqs`, `announcements`, `banners`
2. **First Level Dependencies:** `role_user`, `permission_role`, `subjects`, `teachers`, `students`, `blogs`, `notifications`
3. **Second Level Dependencies:** `courses`, `messages`
4. **Third Level Dependencies:** `course_sections`, `orders`
5. **Fourth Level Dependencies:** `lessons`, `quizzes`, `assignments`, `enrollments`, `order_items`, `payments`, `reviews`, `wishlists`, `favorites`, `certificates`
6. **Fifth Level Dependencies:** `videos`, `pdfs`, `files`, `lesson_progress`, `questions`, `quiz_attempts`, `assignment_submissions`
7. **Sixth Level:** `question_options`

## Scalability & Design Decisions

> [!TIP]
> **Indexing Strategy:** 
> - Unique indexes on `uuid`, `slug`, `email`, and `phone` to ensure instant O(1) lookups.
> - B-Tree indexes on `status` to filter active/archived content instantly without full table scans.
> - Indexes on `published_at` for rapid temporal queries (e.g. "Latest Courses", "Recent Blogs").

> [!IMPORTANT]
> **Constraints & Cascade Rules:**
> - `cascadeOnDelete()` is aggressively utilized for non-critical operational data. (e.g. deleting a `CourseSection` automatically drops all associated `Lessons` and `Videos`).
> - `restrictOnDelete()` is used for financial and critical metadata (e.g. `Orders` cannot be deleted if a `Student` is removed; a `Teacher` cannot be removed if they own a `Course`).

> [!NOTE]
> **Polymorphic Alternatives:**
> Instead of using a highly abstract polymorphic `Media` table, we adhered precisely to the requested specialized tables (`videos`, `pdfs`, `files`). This denormalized approach prevents complex joins and drastically speeds up media delivery for lessons.

## Data Dictionary (Key Tables)

### Users
The central authentication entity. Stores the UUID, global preferences (`language`, `theme`), and login tracking.

### Teachers & Students
These tables map 1:1 to the `users` table via `user_id`. They act as "Profiles" isolating role-specific data (e.g. `experience` for teachers, `grade_id` for students) away from the generic auth table, keeping `users` thin.

### Courses & Lessons
A hierarchal structure: `Course` -> `CourseSection` -> `Lesson`. A lesson can be of various types (`video`, `pdf`, `quiz`, `text`). The actual media content relies on the subsequent child tables (`videos`, `pdfs`).

### E-Commerce (Orders, Payments, Enrollments)
When a student checks out, an `Order` is generated with one or more `OrderItems`. Successful `Payments` trigger `Enrollments`. `restrictOnDelete()` ensures we never orphan financial records.

### Assessments (Quizzes & Assignments)
Quizzes contain `Questions` which contain `QuestionOptions`. The results are logged in `QuizAttempts`. Assignments track manual uploads via `AssignmentSubmissions`.

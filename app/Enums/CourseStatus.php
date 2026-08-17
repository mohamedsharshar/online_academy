<?php

namespace App\Enums;

enum CourseStatus: string
{
    case DRAFT = 'draft';
    case PUBLISHED = 'published';
    case ARCHIVED = 'archived';
    case HIDDEN = 'hidden';

    /**
     * Get the human-readable Arabic label for the status.
     */
    public function label(): string
    {
        return match ($this) {
            self::DRAFT => 'مسودة',
            self::PUBLISHED => 'منشور',
            self::ARCHIVED => 'مؤرشف',
            self::HIDDEN => 'مخفي',
        };
    }

    /**
     * Get the Tailwind color class for status badges.
     */
    public function color(): string
    {
        return match ($this) {
            self::DRAFT => 'amber',
            self::PUBLISHED => 'emerald',
            self::ARCHIVED => 'slate',
            self::HIDDEN => 'rose',
        };
    }

    /**
     * Get the FontAwesome icon class for the status.
     */
    public function icon(): string
    {
        return match ($this) {
            self::DRAFT => 'fa-solid fa-file-pen',
            self::PUBLISHED => 'fa-solid fa-circle-check',
            self::ARCHIVED => 'fa-solid fa-box-archive',
            self::HIDDEN => 'fa-solid fa-eye-slash',
        };
    }

    /**
     * Check if the course is visible to students.
     */
    public function isVisibleToStudents(): bool
    {
        return $this === self::PUBLISHED;
    }
}

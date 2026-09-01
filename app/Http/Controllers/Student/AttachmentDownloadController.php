<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Attachment;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AttachmentDownloadController extends Controller
{
    /**
     * Download a lesson attachment securely.
     */
    public function download(Request $request, Course $course, Lesson $lesson, Attachment $attachment)
    {
        // 1. Verify student enrollment in the course
        $student = $request->user()->student;
        
        if (!$student || !$student->enrollments()->where('course_id', $course->id)->exists()) {
            abort(403, 'You are not enrolled in this course.');
        }

        // 2. Verify lesson belongs to course
        if ($lesson->course_id !== $course->id) {
            abort(404, 'Lesson not found in this course.');
        }

        // 3. Verify attachment belongs to lesson
        if ($attachment->lesson_id !== $lesson->id) {
            abort(404, 'Attachment not found in this lesson.');
        }

        // 4. Reject malformed storage paths before asking the filesystem for a file.
        // The path always comes from the attachment record; this additional check
        // prevents a corrupted record from being used to traverse the disk root.
        $path = ltrim((string) $attachment->file_path, '/\\');

        if ($path === '' || str_contains($path, '..') || $path !== $attachment->file_path) {
            abort(404, 'File not found.');
        }

        // 5. Verify file physically exists on the disk
        $disk = $attachment->disk ?? 'public';
        
        if (!Storage::disk($disk)->exists($path)) {
            abort(404, 'File not found.');
        }

        // 6. Serve the file for download securely
        $fileName = $attachment->original_name ?? $attachment->title;
        
        // Ensure the filename is safe for download headers
        $safeFileName = preg_replace('/[^a-zA-Z0-9_\-\.\x{0600}-\x{06FF}\s]/u', '', $fileName);
        $safeFileName = trim($safeFileName) ?: 'attachment';

        return Storage::disk($disk)->download($path, $safeFileName, [
            'Content-Type' => $attachment->mime_type ?: Storage::disk($disk)->mimeType($path),
        ]);
    }
}

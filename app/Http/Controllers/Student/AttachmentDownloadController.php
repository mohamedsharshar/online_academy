<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Attachment;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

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

        // 4. Verify file physically exists on the disk
        $disk = $attachment->disk ?? 'public';
        
        if (!Storage::disk($disk)->exists($attachment->file_path)) {
            abort(404, 'File not found on the server.');
        }

        // 5. Serve the file for download securely
        $fileName = $attachment->original_name ?? $attachment->title;
        
        // Ensure the filename is safe for download headers
        $safeFileName = preg_replace('/[^a-zA-Z0-9_\-\.\x{0600}-\x{06FF}\s]/u', '', $fileName);

        return Storage::disk($disk)->download($attachment->file_path, $safeFileName);
    }
}

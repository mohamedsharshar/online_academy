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
            return response('Error 403: You are not enrolled in this course.', 403);
        }

        // 2. Verify lesson belongs to course
        if ($lesson->course_id !== $course->id) {
            return response('Error 404: Lesson not found in this course.', 404);
        }

        // 3. Verify attachment belongs to lesson
        if ($attachment->lesson_id !== $lesson->id) {
            return response("Error 404: Attachment (ID: {$attachment->id}) lesson_id is {$attachment->lesson_id}, but requested lesson is {$lesson->id}.", 404);
        }

        // 4. Verify file physically exists on the disk
        $disk = $attachment->disk ?? 'public';
        
        if (!Storage::disk($disk)->exists($attachment->file_path)) {
            return response("Error 404: File physically not found on disk '{$disk}'. Path: {$attachment->file_path}", 404);
        }

        // 5. Serve the file for download securely
        $fileName = $attachment->original_name ?? $attachment->title;
        
        // Ensure the filename is safe for download headers
        $safeFileName = preg_replace('/[^a-zA-Z0-9_\-\.\x{0600}-\x{06FF}\s]/u', '', $fileName);

        return Storage::disk($disk)->download($attachment->file_path, $safeFileName);
    }
}

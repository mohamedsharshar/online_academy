<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateProgressRequest;
use App\Models\Lesson;
use App\Services\ProgressService;
use Illuminate\Http\JsonResponse;

class VideoProgressController extends Controller
{
    protected ProgressService $progressService;

    public function __construct(ProgressService $progressService)
    {
        $this->progressService = $progressService;
    }

    /**
     * Save the current video playback position for the authenticated student.
     *
     * Validates that the student is enrolled in the lesson's course
     * before persisting progress.
     */
    public function store(UpdateProgressRequest $request): JsonResponse
    {
        $student = $request->user()->student;

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'الطالب غير موجود.',
            ], 403);
        }

        $lesson = Lesson::find($request->validated('lesson_id'));

        if (!$lesson) {
            return response()->json([
                'success' => false,
                'message' => 'الدرس غير موجود.',
            ], 404);
        }

        // Verify the student is enrolled in this course
        $isEnrolled = $student->enrollments()
            ->where('course_id', $lesson->course_id)
            ->exists();

        if (!$isEnrolled) {
            return response()->json([
                'success' => false,
                'message' => 'أنت غير مسجل في هذا الكورس.',
            ], 403);
        }

        $currentPosition = (float) $request->validated('current_position');
        $videoDuration = (float) $request->validated('video_duration');

        // Reject invalid values (NaN, Infinity) that passed numeric validation
        if (!is_finite($currentPosition) || !is_finite($videoDuration)) {
            return response()->json([
                'success' => false,
                'message' => 'قيم التشغيل غير صالحة.',
            ], 422);
        }

        $progress = $this->progressService->syncProgress(
            $student->id,
            $lesson->id,
            $currentPosition,
            $videoDuration
        );

        return response()->json([
            'success' => true,
            'message' => 'تم حفظ التقدم.',
            'data' => [
                'last_position' => $progress->last_position,
                'completed' => $progress->completed,
                'completion_percentage' => $progress->completion_percentage,
            ],
        ]);
    }

    /**
     * Retrieve the saved playback position for a specific lesson.
     */
    public function show(Lesson $lesson): JsonResponse
    {
        $student = auth()->user()->student;

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'الطالب غير موجود.',
            ], 403);
        }

        // Verify the student is enrolled in this course
        $isEnrolled = $student->enrollments()
            ->where('course_id', $lesson->course_id)
            ->exists();

        if (!$isEnrolled) {
            return response()->json([
                'success' => false,
                'message' => 'أنت غير مسجل في هذا الكورس.',
            ], 403);
        }

        $progress = $this->progressService->getProgress($student->id, $lesson->id);

        return response()->json([
            'success' => true,
            'data' => [
                'last_position' => $progress?->last_position ?? 0,
                'completed' => $progress?->completed ?? false,
                'completion_percentage' => $progress?->completion_percentage ?? 0,
            ],
        ]);
    }
}

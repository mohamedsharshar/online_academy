<?php

namespace Tests\Feature;

use App\Enums\Roles;
use App\Models\Attachment;
use App\Models\Course;
use App\Models\CourseSection;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AttachmentPermissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_enrolled_student_can_download_a_lesson_attachment(): void
    {
        [$user, $course, $lesson, $attachment] = $this->attachmentScenario();

        $response = $this->actingAs($user)->get($this->downloadUrl($course, $lesson, $attachment));

        $response->assertOk()->assertDownload('lesson-notes.pdf');
    }

    public function test_guest_cannot_download_a_lesson_attachment(): void
    {
        [, $course, $lesson, $attachment] = $this->attachmentScenario();

        $this->get($this->downloadUrl($course, $lesson, $attachment))->assertRedirect(route('login'));
    }

    public function test_unenrolled_student_cannot_download_a_lesson_attachment(): void
    {
        [, $course, $lesson, $attachment] = $this->attachmentScenario();
        $user = $this->studentUser();

        $this->actingAs($user)->get($this->downloadUrl($course, $lesson, $attachment))->assertForbidden();
    }

    public function test_attachment_cannot_be_downloaded_through_another_lesson_url(): void
    {
        [$user, $course, , $attachment] = $this->attachmentScenario();
        $otherLesson = Lesson::create([
            'course_id' => $course->id,
            'section_id' => CourseSection::create(['course_id' => $course->id, 'title' => 'Other section'])->id,
            'title' => 'Other lesson',
            'slug' => 'other-lesson-'.Str::random(8),
        ]);

        $this->actingAs($user)->get($this->downloadUrl($course, $otherLesson, $attachment))->assertNotFound();
    }

    public function test_missing_or_traversal_file_paths_are_not_downloaded(): void
    {
        [$user, $course, $lesson, $attachment] = $this->attachmentScenario();
        $attachment->update(['file_path' => '../.env']);

        $this->actingAs($user)->get($this->downloadUrl($course, $lesson, $attachment))->assertNotFound();
    }

    /** @return array{User, Course, Lesson, Attachment} */
    private function attachmentScenario(): array
    {
        Storage::fake('public');
        $user = $this->studentUser();
        $course = Course::factory()->create();
        $section = CourseSection::create(['course_id' => $course->id, 'title' => 'First section']);
        $lesson = Lesson::create([
            'course_id' => $course->id,
            'section_id' => $section->id,
            'title' => 'Lesson one',
            'slug' => 'lesson-one-'.Str::random(8),
        ]);
        Enrollment::create(['student_id' => $user->student->id, 'course_id' => $course->id]);
        Storage::disk('public')->put('lessons/attachments/notes.pdf', 'PDF test content');
        $attachment = Attachment::create([
            'course_id' => $course->id,
            'lesson_id' => $lesson->id,
            'title' => 'lesson-notes.pdf',
            'original_name' => 'lesson-notes.pdf',
            'generated_name' => 'notes.pdf',
            'file_path' => 'lessons/attachments/notes.pdf',
            'disk' => 'public',
            'mime_type' => 'application/pdf',
            'file_size' => 16,
        ]);

        return [$user, $course, $lesson, $attachment];
    }

    private function studentUser(): User
    {
        Role::findOrCreate(Roles::STUDENT->value, 'web');
        $user = User::factory()->create();
        $user->assignRole(Roles::STUDENT->value);
        Student::factory()->create(['user_id' => $user->id]);

        return $user->fresh('student');
    }

    private function downloadUrl(Course $course, Lesson $lesson, Attachment $attachment): string
    {
        return route('student.course.lesson.attachment.download', compact('course', 'lesson', 'attachment'));
    }
}

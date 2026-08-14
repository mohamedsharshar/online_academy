<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Spatie\Permission\Models\Role;

class TeacherDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Ensure the teacher role exists
        Role::firstOrCreate(['name' => 'teacher']);
    }

    private function createTeacher()
    {
        $user = User::factory()->create();
        $user->assignRole('teacher');
        Teacher::create([
            'user_id' => $user->id,
            'bio' => 'Test Bio',
        ]);
        return $user;
    }

    public function test_teacher_can_access_dashboard()
    {
        $user = $this->createTeacher();
        $response = $this->actingAs($user)->get(route('teacher.dashboard'));
        $response->assertStatus(200);
    }

    public function test_teacher_can_access_courses_manager()
    {
        $user = $this->createTeacher();
        $response = $this->actingAs($user)->get(route('teacher.courses'));
        $response->assertStatus(200);
    }

    public function test_teacher_can_access_course_curriculum()
    {
        $user = $this->createTeacher();
        $course = Course::create([
            'uuid' => \Illuminate\Support\Str::uuid(),
            'teacher_id' => $user->id,
            'title' => 'Test Course',
            'slug' => 'test-course-' . rand(1, 1000),
        ]);

        $response = $this->actingAs($user)->get(route('teacher.courses.curriculum', $course->id));
        $response->assertStatus(200);
    }

    public function test_teacher_can_access_course_attachments()
    {
        $user = $this->createTeacher();
        $course = Course::create([
            'uuid' => \Illuminate\Support\Str::uuid(),
            'teacher_id' => $user->id,
            'title' => 'Test Course',
            'slug' => 'test-course-' . rand(1, 1000),
        ]);

        $response = $this->actingAs($user)->get(route('teacher.courses.attachments', $course->id));
        $response->assertStatus(200);
    }

    public function test_teacher_can_access_course_media()
    {
        $user = $this->createTeacher();
        $course = Course::create([
            'uuid' => \Illuminate\Support\Str::uuid(),
            'teacher_id' => $user->id,
            'title' => 'Test Course',
            'slug' => 'test-course-' . rand(1, 1000),
        ]);

        $response = $this->actingAs($user)->get(route('teacher.courses.media', $course->id));
        $response->assertStatus(200);
    }

    public function test_teacher_can_access_quizzes()
    {
        $user = $this->createTeacher();
        $response = $this->actingAs($user)->get(route('teacher.quizzes'));
        $response->assertStatus(200);
    }

    public function test_teacher_can_access_assignments()
    {
        $user = $this->createTeacher();
        $response = $this->actingAs($user)->get(route('teacher.assignments'));
        $response->assertStatus(200);
    }

    public function test_teacher_can_access_revenue()
    {
        $user = $this->createTeacher();
        $response = $this->actingAs($user)->get(route('teacher.revenue'));
        $response->assertStatus(200);
    }

    public function test_teacher_can_access_students()
    {
        $user = $this->createTeacher();
        $response = $this->actingAs($user)->get(route('teacher.students'));
        $response->assertStatus(200);
    }
}

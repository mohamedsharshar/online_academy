<?php

namespace Tests\Feature\Chat;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Course;
use App\Models\Conversation;
use Livewire\Livewire;
use App\Livewire\Chat\ChatList;
use App\Livewire\Student\LearnCourse;

class ChatFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_see_enrolled_course_teachers_in_chat_list()
    {
        $teacherUser = User::factory()->create();
        $teacher = Teacher::factory()->create(['user_id' => $teacherUser->id]);
        
        $studentUser = User::factory()->create();
        $student = Student::factory()->create(['user_id' => $studentUser->id]);
        
        $course = Course::factory()->create(['teacher_id' => $teacherUser->id]);
        
        $student->enrollments()->create([
            'course_id' => $course->id,
            'progress' => 0,
            'status' => 'active'
        ]);

        $this->actingAs($studentUser);

        Livewire::test(ChatList::class)
            ->assertSee($teacherUser->name);
    }

    public function test_student_can_start_new_conversation_from_chat_list()
    {
        $teacherUser = User::factory()->create();
        $studentUser = User::factory()->create();
        $student = Student::factory()->create(['user_id' => $studentUser->id]);

        $this->actingAs($studentUser);

        Livewire::test(ChatList::class)
            ->call('startNewConversation', $teacherUser->id)
            ->assertDispatched('conversation-selected');
            
        $this->assertDatabaseHas('conversations', [
            'student_id' => $student->id,
        ]);
        
        $this->assertDatabaseHas('teachers', [
            'user_id' => $teacherUser->id,
        ]);
    }

    public function test_student_can_open_chat_from_course_page()
    {
        $teacherUser = User::factory()->create();
        $studentUser = User::factory()->create();
        $student = Student::factory()->create(['user_id' => $studentUser->id]);
        $course = Course::factory()->create(['teacher_id' => $teacherUser->id]);
        
        $student->enrollments()->create([
            'course_id' => $course->id,
            'progress' => 0,
            'status' => 'active'
        ]);

        $this->actingAs($studentUser);

        Livewire::test(LearnCourse::class, ['course' => $course])
            ->call('openChat')
            ->assertSet('showChatModal', true)
            ->assertSet('conversation.course_id', $course->id);
            
        $this->assertDatabaseHas('conversations', [
            'student_id' => $student->id,
            'course_id' => $course->id,
        ]);
    }
}

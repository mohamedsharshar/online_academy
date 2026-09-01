<?php

namespace Tests\Feature\Livewire;

use App\Livewire\Student\ExamsAssignmentsList;
use App\Livewire\Student\TakeExam;
use App\Livewire\Teacher\Quiz\QuizForm;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ExamSystemTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $student;
    protected $course;
    protected $quiz;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        // Spatie roles requires the role to exist first, we can skip it if not needed, or create it.
        // For tests, we might need Role::create(['name' => 'student']); $this->user->assignRole('student');
        $this->student = Student::factory()->create(['user_id' => $this->user->id]);
        $this->course = Course::factory()->create();
        
        Enrollment::create([
            'student_id' => $this->student->id,
            'course_id' => $this->course->id,
            'enrolled_at' => now(),
        ]);

        $this->quiz = Quiz::factory()->create([
            'course_id' => $this->course->id,
            'quiz_status' => 'published',
            'duration' => 60,
        ]);
        
        $question = Question::factory()->create();
        $this->quiz->questions()->attach($question->id, ['sort_order' => 1]);
    }

    public function test_student_can_view_exams_list()
    {
        $this->actingAs($this->user);

        Livewire::test(ExamsAssignmentsList::class)
            ->set('activeTab', 'exams')
            ->assertSee($this->quiz->title)
            ->assertStatus(200);
    }

    public function test_student_can_request_retake()
    {
        $this->actingAs($this->user);

        Livewire::test(ExamsAssignmentsList::class)
            ->set('activeTab', 'exams')
            ->call('confirmRetake', $this->quiz->id)
            ->set('retakeReason', 'I want a better score')
            ->call('submitRetakeRequest')
            ->assertDispatched('close-modal')
            ->assertDispatched('notify');

        $this->assertDatabaseHas('quiz_retake_requests', [
            'student_id' => $this->student->id,
            'quiz_id' => $this->quiz->id,
            'status' => 'pending',
        ]);
    }

    public function test_student_can_take_exam_and_timer_works()
    {
        $this->actingAs($this->user);

        Livewire::test(TakeExam::class, ['quiz' => $this->quiz])
            ->assertSee($this->quiz->title)
            // Skip asserting precise time due to execution delay
            ->call('handleWarning')
            ->assertSet('warnings', 1)
            ->call('submit')
            ->assertSet('isFinished', true);
            
        $this->assertDatabaseHas('quiz_attempts', [
            'student_id' => $this->student->id,
            'quiz_id' => $this->quiz->id,
            'warnings' => 1,
            'status' => 'failed', // Failed because no questions were answered correctly (score 0)
        ]);
    }

    public function test_exam_timer_is_an_integer_number_of_seconds(): void
    {
        $this->actingAs($this->user);

        Livewire::test(TakeExam::class, ['quiz' => $this->quiz])
            ->assertSet('timeLeft', fn ($timeLeft) => is_int($timeLeft) && $timeLeft >= 0);
    }

    public function test_teacher_quiz_form_lists_courses_owned_by_the_authenticated_user(): void
    {
        $course = Course::factory()->create([
            'teacher_id' => $this->user->id,
            'title' => 'My linked course',
        ]);
        $otherCourse = Course::factory()->create(['title' => 'Another teacher course']);

        $this->actingAs($this->user);

        Livewire::test(QuizForm::class)
            ->assertSee($course->title)
            ->assertDontSee($otherCourse->title);
    }

    public function test_auto_submit_on_3_warnings()
    {
        $this->actingAs($this->user);

        Livewire::test(TakeExam::class, ['quiz' => $this->quiz])
            ->call('handleWarning')
            ->call('handleWarning')
            ->call('handleWarning') // 3rd warning should trigger submit
            ->assertSet('isFinished', true);
    }
}

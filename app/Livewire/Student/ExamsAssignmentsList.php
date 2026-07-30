<?php

namespace App\Livewire\Student;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\QuizRetakeRequest;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Livewire\Attributes\Url;

class ExamsAssignmentsList extends Component
{
    use WithPagination, WithFileUploads;

    #[Url]
    public $activeTab = 'assignments'; // 'assignments' or 'exams'
    
    #[Url]
    public $assignmentFilter = 'all'; // 'all', 'pending', 'submitted', 'late'
    
    #[Url]
    public $examFilter = 'all'; // 'all', 'available', 'passed', 'failed'



    // Modals state (Exams)
    public $examToStart = null;
    public $examToStartTitle = '';
    public $examToRetake = null;
    public $retakeReason = '';

    // Modals state (Assignments)
    public $assignmentToSubmit = null;
    public $assignmentToSubmitTitle = '';
    public $assignmentFile;
    public $assignmentNote = '';

    public function setTab($tab)
    {
        $this->activeTab = $tab;
        $this->resetPage();
    }

    public function setAssignmentFilter($filter)
    {
        $this->assignmentFilter = $filter;
        $this->resetPage();
    }

    public function setExamFilter($filter)
    {
        $this->examFilter = $filter;
        $this->resetPage();
    }

    public function render()
    {
        $student = Auth::user()->student;

        // Fetch Assignments based on enrolled courses
        $enrolledCourseIds = $student->enrollments()->pluck('course_id')->toArray();

        $assignmentsQuery = Assignment::whereIn('course_id', $enrolledCourseIds)
            ->with(['course', 'lesson', 'submissions' => function ($query) use ($student) {
                $query->where('student_id', $student->id);
            }]);

        if ($this->assignmentFilter === 'pending') {
            $assignmentsQuery->whereDoesntHave('submissions', function ($query) use ($student) {
                $query->where('student_id', $student->id)->whereNotNull('submitted_at');
            })->where(function($query) {
                $query->whereNull('due_date')->orWhere('due_date', '>=', now());
            });
        } elseif ($this->assignmentFilter === 'submitted') {
            $assignmentsQuery->whereHas('submissions', function ($query) use ($student) {
                $query->where('student_id', $student->id)->whereNotNull('submitted_at');
            });
        } elseif ($this->assignmentFilter === 'late') {
            $assignmentsQuery->whereDoesntHave('submissions', function ($query) use ($student) {
                $query->where('student_id', $student->id)->whereNotNull('submitted_at');
            })->whereNotNull('due_date')->where('due_date', '<', now());
        }

        $assignments = $assignmentsQuery->latest('due_date')->paginate(9, ['*'], 'assignmentsPage');

        // Fetch Quizzes/Exams based on enrolled courses
        $examsQuery = Quiz::whereIn('course_id', $enrolledCourseIds)
            ->with(['course', 'lesson', 'attempts' => function ($query) use ($student) {
                $query->where('student_id', $student->id)->latest('score');
            }, 'retakeRequests' => function ($query) use ($student) {
                $query->where('student_id', $student->id)->where('status', 'pending');
            }]);

        if ($this->examFilter === 'available') {
            $examsQuery->where('quiz_status', 'published')->whereDoesntHave('attempts', function ($query) use ($student) {
                $query->where('student_id', $student->id)->where('status', 'passed');
            });
        } elseif ($this->examFilter === 'passed') {
            $examsQuery->whereHas('attempts', function ($query) use ($student) {
                $query->where('student_id', $student->id)->where('status', 'passed');
            });
        } elseif ($this->examFilter === 'failed') {
            $examsQuery->whereHas('attempts', function ($query) use ($student) {
                $query->where('student_id', $student->id)->where('status', 'failed');
            })->whereDoesntHave('attempts', function ($query) use ($student) {
                $query->where('student_id', $student->id)->where('status', 'passed');
            });
        }

        $exams = $examsQuery->latest('created_at')->paginate(9, ['*'], 'examsPage');

        return view('livewire.student.exams-assignments-list', [
            'assignments' => $assignments,
            'exams' => $exams,
            'student' => $student,
        ])->layout('layouts.student');
    }

    public function confirmStart($examId, $title)
    {
        $this->examToStart = $examId;
        $this->examToStartTitle = $title;
        $this->dispatch('open-modal', 'start-exam-modal');
    }

    public function startExam()
    {
        if ($this->examToStart) {
            return redirect()->route('student.exams.take', $this->examToStart);
        }
    }

    public function confirmRetake($examId)
    {
        $this->examToRetake = $examId;
        $this->retakeReason = '';
        $this->dispatch('open-modal', 'retake-exam-modal');
    }

    public function submitRetakeRequest()
    {
        $this->validate([
            'retakeReason' => 'required|min:10',
        ]);

        QuizRetakeRequest::create([
            'student_id' => auth()->user()->student->id,
            'quiz_id' => $this->examToRetake,
            'reason' => $this->retakeReason,
            'status' => 'pending',
        ]);

        $this->dispatch('close-modal', 'retake-exam-modal');
        $this->dispatch('notify', ['message' => 'تم إرسال طلب إعادة الاختبار للمدرس بنجاح.', 'type' => 'success']);
        
        $this->examToRetake = null;
        $this->retakeReason = '';
    }
}

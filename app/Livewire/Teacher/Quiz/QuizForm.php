<?php

namespace App\Livewire\Teacher\Quiz;

use App\Models\Course;
use App\Models\Quiz;
use Livewire\Component;

class QuizForm extends Component
{
    public $quiz;
    public $isEdit = false;

    // Form fields
    public $course_id;
    public $title;
    public $description;
    public $duration = 30; // minutes
    public $passing_score = 50;
    public $maximum_attempts = 1;
    public $quiz_status = 'draft';
    public $random_questions = false;
    public $random_options = false;
    public $show_correct_answers = true;
    public $show_score = true;
    public $available_from;
    public $available_until;

    public function mount($quizId = null)
    {
        if ($quizId instanceof Quiz) {
            $quizId = $quizId->id;
        }

        if ($quizId) {
            $this->isEdit = true;
            $teacher = \App\Models\Teacher::where('user_id', auth()->id())->first();
            $teacherId = $teacher ? $teacher->id : auth()->id();
            
            // Validate the quiz belongs to a course owned by the teacher
            $this->quiz = Quiz::where('id', $quizId)
                ->whereHas('course', function($q) use ($teacherId) {
                    $q->where('teacher_id', $teacherId);
                })->firstOrFail();

            $this->course_id = $this->quiz->course_id;
            $this->title = $this->quiz->title;
            $this->description = $this->quiz->description;
            $this->duration = $this->quiz->duration;
            $this->passing_score = $this->quiz->passing_score;
            $this->maximum_attempts = $this->quiz->maximum_attempts;
            $this->quiz_status = $this->quiz->quiz_status;
            $this->random_questions = $this->quiz->random_questions;
            $this->random_options = $this->quiz->random_options;
            $this->show_correct_answers = $this->quiz->show_correct_answers;
            $this->show_score = $this->quiz->show_score;
            
            $this->available_from = $this->quiz->available_from ? $this->quiz->available_from->format('Y-m-d\TH:i') : null;
            $this->available_until = $this->quiz->available_until ? $this->quiz->available_until->format('Y-m-d\TH:i') : null;
        }
    }

    public function save()
    {
        $this->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'nullable|integer|min:1',
            'passing_score' => 'required|integer|min:1|max:100',
            'maximum_attempts' => 'required|integer|min:1',
            'quiz_status' => 'required|in:draft,published,archived',
            'available_from' => 'nullable|date',
            'available_until' => 'nullable|date|after_or_equal:available_from',
        ]);

        // Validate teacher owns this course
        $teacher = \App\Models\Teacher::where('user_id', auth()->id())->first();
        $teacherId = $teacher ? $teacher->id : auth()->id();
        $course = Course::where('id', $this->course_id)->where('teacher_id', $teacherId)->firstOrFail();

        $data = [
            'course_id' => $this->course_id,
            'title' => $this->title,
            'description' => $this->description,
            'duration' => $this->duration,
            'passing_score' => $this->passing_score,
            'maximum_attempts' => $this->maximum_attempts,
            'quiz_status' => $this->quiz_status,
            'random_questions' => $this->random_questions,
            'random_options' => $this->random_options,
            'show_correct_answers' => $this->show_correct_answers,
            'show_score' => $this->show_score,
            'available_from' => $this->available_from,
            'available_until' => $this->available_until,
        ];

        if ($this->isEdit) {
            $this->quiz->update($data);
            session()->flash('message', 'تم تحديث الاختبار بنجاح.');
        } else {
            Quiz::create($data);
            session()->flash('message', 'تم إنشاء الاختبار بنجاح.');
        }

        $this->dispatch('form-saved'); // Clear localStorage draft

        return redirect()->route('teacher.quizzes');
    }

    public function render()
    {
        $teacher = \App\Models\Teacher::where('user_id', auth()->id())->first();
        $teacherId = $teacher ? $teacher->id : auth()->id();
        
        return view('livewire.teacher.quiz.quiz-form', [
            'courses' => Course::where('teacher_id', $teacherId)->get()
        ])->layout('layouts.teacher');
    }
}

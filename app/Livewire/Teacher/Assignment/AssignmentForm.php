<?php

namespace App\Livewire\Teacher\Assignment;

use App\Models\Assignment;
use App\Models\Course;
use Livewire\Component;

class AssignmentForm extends Component
{
    public $assignment;
    public $isEdit = false;

    // Form fields
    public $course_id;
    public $title;
    public $description;
    public $instructions;
    public $status = 'draft';
    public $available_from;
    public $due_date;
    public $max_grade = 10;
    public $passing_grade = 5;
    public $allow_late_submission = false;
    public $allow_resubmission = false;

    public function mount($assignmentId = null)
    {
        if ($assignmentId instanceof Assignment) {
            $assignmentId = $assignmentId->id;
        }

        if ($assignmentId) {
            $this->isEdit = true;
            $teacher = \App\Models\Teacher::where('user_id', auth()->id())->first();
            $teacherId = $teacher ? $teacher->id : auth()->id();
            
            // Validate the assignment belongs to the teacher
            $this->assignment = Assignment::where('id', $assignmentId)
                ->where('teacher_id', $teacherId)
                ->firstOrFail();

            $this->course_id = $this->assignment->course_id;
            $this->title = $this->assignment->title;
            $this->description = $this->assignment->description;
            $this->instructions = $this->assignment->instructions;
            $this->status = $this->assignment->status;
            $this->max_grade = $this->assignment->max_grade;
            $this->passing_grade = $this->assignment->passing_grade;
            $this->allow_late_submission = $this->assignment->allow_late_submission;
            $this->allow_resubmission = $this->assignment->allow_resubmission;
            
            $this->available_from = $this->assignment->available_from ? $this->assignment->available_from->format('Y-m-d\TH:i') : null;
            $this->due_date = $this->assignment->due_date ? $this->assignment->due_date->format('Y-m-d\TH:i') : null;
        } else {
            $this->due_date = now()->addDays(7)->format('Y-m-d\TH:i');
        }
    }

    public function save()
    {
        $this->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'instructions' => 'nullable|string',
            'status' => 'required|in:draft,published,archived',
            'max_grade' => 'required|integer|min:1',
            'passing_grade' => 'required|integer|min:1|lte:max_grade',
            'available_from' => 'nullable|date',
            'due_date' => 'nullable|date|after_or_equal:available_from',
        ]);

        $teacher = \App\Models\Teacher::where('user_id', auth()->id())->first();
        $teacherId = $teacher ? $teacher->id : auth()->id();
        
        // Ensure teacher owns the course
        $course = Course::where('id', $this->course_id)->where('teacher_id', $teacherId)->firstOrFail();

        $data = [
            'teacher_id' => $teacherId,
            'course_id' => $this->course_id,
            'title' => $this->title,
            'description' => $this->description,
            'instructions' => $this->instructions,
            'status' => $this->status,
            'max_grade' => $this->max_grade,
            'passing_grade' => $this->passing_grade,
            'allow_late_submission' => $this->allow_late_submission,
            'allow_resubmission' => $this->allow_resubmission,
            'available_from' => $this->available_from,
            'due_date' => $this->due_date,
        ];

        if ($this->isEdit) {
            $this->assignment->update($data);
            session()->flash('message', 'تم تحديث الواجب بنجاح.');
        } else {
            Assignment::create($data);
            session()->flash('message', 'تم إنشاء الواجب بنجاح.');
        }

        $this->dispatch('form-saved'); // Clear localStorage draft

        return redirect()->route('teacher.assignments');
    }

    public function render()
    {
        $teacher = \App\Models\Teacher::where('user_id', auth()->id())->first();
        $teacherId = $teacher ? $teacher->id : auth()->id();
        
        return view('livewire.teacher.assignment.assignment-form', [
            'courses' => Course::where('teacher_id', $teacherId)->get()
        ])->layout('layouts.teacher');
    }
}

<?php

namespace App\Livewire\Teacher\Courses;

use Livewire\Component;
use App\Models\Course;
use Livewire\WithPagination;

class CourseManager extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';

    public function render()
    {
        $teacherId = \App\Models\Teacher::where('user_id', auth()->id())->value('id');

        $courses = Course::where('teacher_id', $teacherId)
            ->when($this->search, function($query) {
                $query->where('title', 'like', '%' . $this->search . '%');
            })
            ->when($this->statusFilter, function($query) {
                $query->where('status', $this->statusFilter);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.teacher.courses.course-manager', compact('courses'))
               ->layout('layouts.teacher');
    }

    public function delete($id)
    {
        $course = Course::findOrFail($id);
        
        $teacherId = \App\Models\Teacher::where('user_id', auth()->id())->value('id');
        
        if ($course->teacher_id !== $teacherId) {
            abort(403);
        }

        $course->delete();
        session()->flash('message', 'تم حذف الكورس بنجاح.');
    }
}
<?php

namespace App\Livewire\Teacher\Attachments;

use Livewire\Component;
use App\Models\Course;
use App\Repositories\AttachmentRepository;

class DocumentManager extends Component
{
    public $courseId;
    public $courseTitle;
    public $attachments = [];

    public function mount($courseId, AttachmentRepository $repo)
    {
        $this->courseId = $courseId;
        
        $course = Course::findOrFail($courseId);
        
        // Authorization check
        $teacherId = \App\Models\Teacher::where('user_id', auth()->id())->value('id');
        if ($course->teacher_id !== $teacherId) {
            abort(403, 'Unauthorized access to this course.');
        }

        $this->courseTitle = $course->title;
        $this->attachments = $repo->getByCourse($courseId);
    }

    public function render()
    {
        return view('livewire.teacher.attachments.document-manager')->layout('layouts.teacher');
    }
}
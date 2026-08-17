<?php

namespace App\Livewire\Teacher\Media;

use Livewire\Component;
use App\Models\Course;
use App\Repositories\VideoRepository;

class VideoManager extends Component
{
    public $courseId;
    public $courseTitle;
    public $videos = [];

    public function mount($courseId, VideoRepository $videoRepo)
    {
        $this->courseId = $courseId;
        
        $course = Course::findOrFail($courseId);
        
        // Authorization check
        $teacherId = auth()->id();
        if ($course->teacher_id !== $teacherId) {
            abort(403, 'Unauthorized access to this course.');
        }
        
        $this->courseTitle = $course->title;
        $this->videos = $videoRepo->getAllByCourse($courseId);
    }

    public function render()
    {
        return view('livewire.teacher.media.video-manager')->layout('layouts.teacher');
    }
}
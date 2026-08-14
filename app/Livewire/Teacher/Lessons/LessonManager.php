<?php

namespace App\Livewire\Teacher\Lessons;

use Livewire\Component;
use App\Models\Course;
use App\Repositories\SectionRepository;
use App\Services\LessonSortingService;

class LessonManager extends Component
{
    public $courseId;
    public $courseTitle;
    public $sections = [];

    public function mount($courseId, SectionRepository $sectionRepo)
    {
        $this->courseId = $courseId;
        
        $course = Course::findOrFail($courseId);
        
        // Authorization check
        if ($course->teacher_id !== auth()->id()) {
            abort(403, 'Unauthorized access to this course.');
        }

        $this->courseTitle = $course->title;
        $this->loadSections($sectionRepo);
    }

    public function loadSections(SectionRepository $sectionRepo)
    {
        $this->sections = $sectionRepo->getAllByCourse($this->courseId);
    }

    public function updateLessonOrder($list, LessonSortingService $sortingService, SectionRepository $sectionRepo)
    {
        foreach ($list as $sectionData) {
            $sectionId = $sectionData['value'];
            $lessonIds = collect($sectionData['items'])->pluck('value')->toArray();
            $sortingService->reorderLessons($lessonIds, $sectionId);
        }
        $this->loadSections($sectionRepo);
        session()->flash('message', 'تم تحديث ترتيب الدروس بنجاح.');
    }

    public function render()
    {
        return view('livewire.teacher.lessons.lesson-manager')->layout('layouts.teacher');
    }
}
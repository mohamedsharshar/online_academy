<?php

namespace App\Livewire\Teacher\Lessons;

use Livewire\Component;
use App\Services\LessonService;
use App\Repositories\SectionRepository;
use App\Services\LessonSortingService;

class LessonManager extends Component
{
    public $courseId;
    public $sections = [];

    public function mount($courseId, SectionRepository $sectionRepo)
    {
        $this->courseId = $courseId;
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
        return view('livewire.teacher.lessons.lesson-manager')->layout('layouts.app');
    }
}
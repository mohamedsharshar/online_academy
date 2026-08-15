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

    // Section Modal
    public $showSectionModal = false;
    public $sectionTitle = '';
    public $sectionDescription = '';

    // Lesson Modal
    public $showLessonModal = false;
    public $lessonTitle = '';
    public $lessonSectionId = '';
    public $lessonType = 'video';
    public $lessonDescription = '';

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

    public function openSectionModal()
    {
        $this->sectionTitle = '';
        $this->sectionDescription = '';
        $this->showSectionModal = true;
    }

    public function closeSectionModal()
    {
        $this->showSectionModal = false;
    }

    public function saveSection(SectionRepository $sectionRepo)
    {
        $this->validate([
            'sectionTitle' => 'required|string|max:255',
            'sectionDescription' => 'nullable|string',
        ]);

        \App\Models\CourseSection::create([
            'course_id' => $this->courseId,
            'title' => $this->sectionTitle,
            'description' => $this->sectionDescription,
            'sort_order' => \App\Models\CourseSection::where('course_id', $this->courseId)->max('sort_order') + 1,
        ]);

        $this->closeSectionModal();
        $this->loadSections($sectionRepo);
        session()->flash('message', 'تم إضافة القسم بنجاح.');
    }

    public function openLessonModal()
    {
        if (empty($this->sections)) {
            session()->flash('message', 'الرجاء إضافة قسم أولاً.');
            return;
        }
        $this->lessonTitle = '';
        $this->lessonDescription = '';
        $this->lessonSectionId = $this->sections[0]->id ?? '';
        $this->lessonType = 'video';
        $this->showLessonModal = true;
    }

    public function closeLessonModal()
    {
        $this->showLessonModal = false;
    }

    public function saveLesson(SectionRepository $sectionRepo)
    {
        $this->validate([
            'lessonTitle' => 'required|string|max:255',
            'lessonSectionId' => 'required|exists:course_sections,id',
            'lessonType' => 'required|in:video,text,document,quiz,live',
        ]);

        \App\Models\Lesson::create([
            'course_id' => $this->courseId,
            'section_id' => $this->lessonSectionId,
            'title' => $this->lessonTitle,
            'slug' => \Illuminate\Support\Str::slug($this->lessonTitle) . '-' . uniqid(),
            'lesson_type' => $this->lessonType,
            'description' => $this->lessonDescription,
            'status' => 'draft',
            'preview' => false,
            'sort_order' => \App\Models\Lesson::where('section_id', $this->lessonSectionId)->max('sort_order') + 1,
        ]);

        $this->closeLessonModal();
        $this->loadSections($sectionRepo);
        session()->flash('message', 'تم إضافة الدرس بنجاح. يمكنك تعديله لإضافة المحتوى.');
    }

    public function render()
    {
        return view('livewire.teacher.lessons.lesson-manager')->layout('layouts.teacher');
    }
}
<?php

namespace App\Livewire\Student;

use Livewire\Component;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\LessonQuestion;
use App\Models\Note;

class LearnCourse extends Component
{
    public Course $course;
    public ?Lesson $activeLesson = null;
    public $enrollment;
    public string $noteContent = '';
    public string $questionContent = '';

    // UI State for replacing AlpineJS
    public ?string $activePanel = null;
    public bool $mobileSidebar = false;
    public array $openSections = [];

    // Video Progress Resume
    public int $lastPosition = 0;
    public bool $lessonCompleted = false;

    // Chat Integration
    public bool $showChatModal = false;
    public ?\App\Models\Conversation $conversation = null;

    public function mount(Course $course, ?Lesson $lesson = null)
    {
        $this->course = $course;
        
        $student = auth()->user()->student;
        $this->enrollment = $student->enrollments()->where('course_id', $this->course->id)->firstOrFail();

        $sections = $this->course->sections()->with(['lessons' => function($query) {
            $query->orderBy('sort_order')->orderBy('id');
        }, 'lessons.video'])->orderBy('sort_order')->orderBy('id')->get();

        if ($lesson && $lesson->course_id === $this->course->id) {
            $this->activeLesson = $lesson;
        } elseif ($this->enrollment->current_lesson_id) {
            $savedLesson = Lesson::with(['video', 'attachments'])->find($this->enrollment->current_lesson_id);
            if ($savedLesson && $savedLesson->course_id === $this->course->id) {
                $this->activeLesson = $savedLesson;
            }
        }

        if (! $this->activeLesson) {
            $firstSection = $sections->first();
            if ($firstSection) {
                $this->activeLesson = $firstSection->lessons->first();
            }
        }

        if ($this->activeLesson && $this->enrollment->current_lesson_id !== $this->activeLesson->id) {
            $this->enrollment->update(['current_lesson_id' => $this->activeLesson->id]);
        }

        // Load saved video progress for resume
        $this->loadSavedProgress();

        // Initialize sections open state to true
        foreach ($sections as $section) {
            $this->openSections[$section->id] = true;
        }
    }

    public function setActiveLesson($lessonId)
    {
        $lesson = Lesson::with(['video', 'attachments'])->find($lessonId);
        if ($lesson && $lesson->course_id === $this->course->id) {
            $this->activeLesson = $lesson;
            $this->enrollment->update(['current_lesson_id' => $lesson->id]);
            $this->reset(['noteContent', 'questionContent']);

            // Load progress for the new lesson and notify JS
            $this->loadSavedProgress();
            $this->dispatch('lesson-changed', [
                'lessonId' => $lesson->id,
                'lastPosition' => $this->lastPosition,
                'completed' => $this->lessonCompleted,
            ]);
        }
    }

    /**
     * Load the saved video progress (last_position) for the active lesson.
     */
    private function loadSavedProgress(): void
    {
        $this->lastPosition = 0;
        $this->lessonCompleted = false;

        if (!$this->activeLesson) {
            return;
        }

        $student = auth()->user()->student;
        $progress = LessonProgress::where('student_id', $student->id)
            ->where('lesson_id', $this->activeLesson->id)
            ->first();

        if ($progress) {
            $this->lastPosition = (int) ($progress->last_position ?? 0);
            $this->lessonCompleted = (bool) $progress->completed;
        }
    }

    public function toggleSection($sectionId)
    {
        if (!isset($this->openSections[$sectionId])) {
            $this->openSections[$sectionId] = true;
        }
        $this->openSections[$sectionId] = !$this->openSections[$sectionId];
    }

    public function toggleMobileSidebar()
    {
        $this->mobileSidebar = !$this->mobileSidebar;
    }

    public function togglePanel($panelName)
    {
        if ($this->activePanel === $panelName) {
            $this->activePanel = null;
        } else {
            $this->activePanel = $panelName;
        }
    }

    public function openChat()
    {
        $user = auth()->user();
        if (!$user->hasRole('student') || !$user->student) {
            return;
        }

        $teacher = \App\Models\Teacher::firstOrCreate(['user_id' => $this->course->teacher_id]);
        
        $this->conversation = \App\Models\Conversation::firstOrCreate([
            'student_id' => $user->student->id,
            'teacher_id' => $teacher->id,
            'course_id' => $this->course->id,
        ]);
        
        $this->showChatModal = true;
    }

    public function markAsCompleted(int $lessonId)
    {
        $lesson = Lesson::find($lessonId);
        if (! $lesson || $lesson->course_id !== $this->course->id) {
            return;
        }

        $student = auth()->user()->student;

        // Mark this lesson as completed
        LessonProgress::updateOrCreate(
            ['student_id' => $student->id, 'lesson_id' => $lesson->id],
            ['completed' => true, 'completed_at' => now()]
        );

        // Calculate new progress for the course
        $sectionIds = $this->course->sections()->pluck('id');
        $totalLessons = Lesson::whereIn('section_id', $sectionIds)->count();
        
        $completedLessons = LessonProgress::where('student_id', $student->id)
            ->whereIn('lesson_id', function($query) use ($sectionIds) {
                $query->select('id')->from('lessons')->whereIn('section_id', $sectionIds);
            })
            ->where('completed', true)
            ->count();

        $progress = $totalLessons > 0 ? round(($completedLessons / $totalLessons) * 100) : 0;
        
        $this->enrollment->update([
            'progress' => $progress,
            'status' => $progress >= 100 ? 'completed' : 'active',
            'completed_at' => $progress >= 100 ? now() : null,
            'current_lesson_id' => $lesson->id,
        ]);

        $this->dispatch('notify', message: 'تم إكمال الدرس بنجاح!', type: 'success');

        // Advance to next lesson
        $this->goToNextLesson($lesson->id);
    }

    public function goToNextLesson(int $currentLessonId)
    {
        $sections = $this->course->sections()->with(['lessons' => function($query) {
            $query->orderBy('sort_order')->orderBy('id');
        }])->orderBy('sort_order')->orderBy('id')->get();

        $allLessons = collect();
        foreach ($sections as $section) {
            foreach ($section->lessons as $lesson) {
                $allLessons->push($lesson);
            }
        }

        $currentIndex = $allLessons->search(function($l) use ($currentLessonId) {
            return $l->id === $currentLessonId;
        });

        if ($currentIndex !== false && $currentIndex < $allLessons->count() - 1) {
            $nextLesson = $allLessons[$currentIndex + 1];
            $this->setActiveLesson($nextLesson->id);
            return;
        }

        session()->flash('message', 'مبروك! لقد أتممت هذا الكورس بنجاح.');
        $this->dispatch('notify', message: 'مبروك! لقد أتممت جميع دروس هذا الكورس بنجاح.', type: 'success');
    }

    public function saveNote(): void
    {
        $this->validate([
            'noteContent' => 'required|string|min:2|max:5000',
        ], [
            'noteContent.required' => 'اكتب ملاحظة قبل الحفظ.',
            'noteContent.min' => 'الملاحظة قصيرة جدًا.',
            'noteContent.max' => 'الملاحظة طويلة جدًا.',
        ]);

        if (! $this->activeLesson) {
            return;
        }

        $student = auth()->user()->student;

        Note::create([
            'student_id' => $student->id,
            'lesson_id' => $this->activeLesson->id,
            'content' => $this->noteContent,
            'timestamp_reference' => null,
            'is_private' => true,
        ]);

        $this->reset('noteContent');
        $this->dispatch('notify', message: 'تم حفظ الملاحظة بنجاح.', type: 'success');
    }

    public function deleteNote(int $noteId): void
    {
        $student = auth()->user()->student;

        $note = Note::where('id', $noteId)
            ->where('student_id', $student->id)
            ->first();

        if ($note) {
            $note->delete();
            $this->dispatch('notify', message: 'تم حذف الملاحظة.', type: 'success');
        }
    }

    public function submitQuestion(): void
    {
        $this->validate([
            'questionContent' => 'required|string|min:5|max:5000',
        ], [
            'questionContent.required' => 'اكتب سؤالك قبل الإرسال.',
            'questionContent.min' => 'السؤال قصير جدًا، وضّح أكثر.',
            'questionContent.max' => 'السؤال طويل جدًا.',
        ]);

        if (! $this->activeLesson) {
            return;
        }

        $student = auth()->user()->student;

        LessonQuestion::create([
            'student_id' => $student->id,
            'lesson_id' => $this->activeLesson->id,
            'question' => $this->questionContent,
        ]);

        $this->reset('questionContent');
        $this->dispatch('notify', message: 'تم إرسال سؤالك بنجاح.', type: 'success');
    }

    public function render()
    {
        $student = auth()->user()->student;

        $sections = $this->course->sections()->with(['lessons' => function($query) {
            $query->orderBy('sort_order')->orderBy('id');
        }, 'lessons.video', 'lessons.attachments'])->orderBy('sort_order')->orderBy('id')->get();
        
        // Fetch completed lesson IDs to show checkmarks
        $sectionIds = $sections->pluck('id');
        $completedLessonIds = LessonProgress::where('student_id', $student->id)
            ->whereIn('lesson_id', function($query) use ($sectionIds) {
                $query->select('id')->from('lessons')->whereIn('section_id', $sectionIds);
            })
            ->where('completed', true)
            ->pluck('lesson_id')
            ->toArray();

        $lessonNotes = collect();
        $lessonQuestions = collect();

        if ($this->activeLesson) {
            $lessonNotes = Note::where('student_id', $student->id)
                ->where('lesson_id', $this->activeLesson->id)
                ->latest('created_at')
                ->take(20)
                ->get();

            $lessonQuestions = LessonQuestion::where('lesson_id', $this->activeLesson->id)
                ->where('student_id', $student->id)
                ->latest('created_at')
                ->take(20)
                ->get();
        }

        return view('livewire.student.learn-course', compact('sections', 'completedLessonIds', 'lessonNotes', 'lessonQuestions'))
            ->layout('layouts.player');
    }
}

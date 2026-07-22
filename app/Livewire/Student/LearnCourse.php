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
    public $sections;
    public $enrollment;
    public string $noteContent = '';
    public string $questionContent = '';

    public function mount(Course $course, ?Lesson $lesson = null)
    {
        $this->course = $course;
        
        $student = auth()->user()->student;
        $this->enrollment = $student->enrollments()->where('course_id', $this->course->id)->firstOrFail();

        // Eager load sections and lessons
        $this->sections = $this->course->sections()->with(['lessons' => function($query) {
            $query->orderBy('sort_order');
        }, 'lessons.video'])->orderBy('sort_order')->get();

        if ($lesson && $lesson->course_id === $this->course->id) {
            $this->activeLesson = $lesson;
        } else {
            // Find first lesson if none provided
            $firstSection = $this->sections->first();
            if ($firstSection) {
                $this->activeLesson = $firstSection->lessons->first();
            }
        }
    }

    public function setActiveLesson($lessonId)
    {
        $lesson = Lesson::with('video')->find($lessonId);
        if ($lesson && $lesson->course_id === $this->course->id) {
            $this->activeLesson = $lesson;
            $this->reset(['noteContent', 'questionContent']);
        }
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
        $totalLessons = $this->course->sections()->withCount('lessons')->get()->sum('lessons_count');
        
        $completedLessons = LessonProgress::where('student_id', $student->id)
            ->whereIn('lesson_id', function($query) {
                $query->select('id')->from('lessons')->where('course_id', $this->course->id);
            })
            ->where('completed', true)
            ->count();

        $progress = $totalLessons > 0 ? ($completedLessons / $totalLessons) * 100 : 0;
        
        $this->enrollment->update([
            'progress' => $progress,
            'status' => $progress >= 100 ? 'completed' : 'active',
            'completed_at' => $progress >= 100 ? now() : null
        ]);

        // Find next lesson to automatically load it
        return $this->goToNextLesson($lesson->id);
    }

    public function goToNextLesson(int $currentLessonId)
    {
        // Flatten all lessons into a single collection sorted by section and lesson sort_order
        $allLessons = collect();
        foreach ($this->sections as $section) {
            foreach ($section->lessons as $lesson) {
                $allLessons->push($lesson);
            }
        }

        $currentIndex = $allLessons->search(function($l) use ($currentLessonId) {
            return $l->id === $currentLessonId;
        });

        if ($currentIndex !== false && $currentIndex < $allLessons->count() - 1) {
            $nextLesson = $allLessons[$currentIndex + 1];
            return redirect()->route('student.course.learn', ['course' => $this->course->slug, 'lesson' => $nextLesson->slug]);
        }

        // Course completed
        session()->flash('message', 'مبروك! لقد أتممت هذا الكورس بنجاح.');

        $currentLesson = $allLessons->firstWhere('id', $currentLessonId);
        if ($currentLesson) {
            return redirect()->route('student.course.learn', ['course' => $this->course->slug, 'lesson' => $currentLesson->slug]);
        }

        return redirect()->route('student.course.learn', ['course' => $this->course->slug]);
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
        
        // Fetch completed lesson IDs to show checkmarks
        $completedLessonIds = LessonProgress::where('student_id', $student->id)
            ->whereIn('lesson_id', function($query) {
                $query->select('id')->from('lessons')->where('course_id', $this->course->id);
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

        return view('livewire.student.learn-course', compact('completedLessonIds', 'lessonNotes', 'lessonQuestions'))
            ->layout('layouts.player');
    }
}

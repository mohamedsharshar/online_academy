<?php

namespace App\Livewire\Student;

use Livewire\Component;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Enrollment;
use App\Models\LessonProgress;

class LearnCourse extends Component
{
    public Course $course;
    public ?Lesson $activeLesson = null;
    public $sections;
    public $enrollment;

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
        }
    }

    public function markAsCompleted(Lesson $lesson)
    {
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
        $this->goToNextLesson($lesson);
    }

    public function goToNextLesson(Lesson $currentLesson)
    {
        // Flatten all lessons into a single collection sorted by section and lesson sort_order
        $allLessons = collect();
        foreach ($this->sections as $section) {
            foreach ($section->lessons as $lesson) {
                $allLessons->push($lesson);
            }
        }

        $currentIndex = $allLessons->search(function($l) use ($currentLesson) {
            return $l->id === $currentLesson->id;
        });

        if ($currentIndex !== false && $currentIndex < $allLessons->count() - 1) {
            $nextLesson = $allLessons[$currentIndex + 1];
            return redirect()->route('student.course.learn', ['course' => $this->course->slug, 'lesson' => $nextLesson->slug]);
        }

        // Course completed
        session()->flash('message', 'مبروك! لقد أتممت هذا الكورس بنجاح.');
        return redirect()->route('student.course.learn', ['course' => $this->course->slug, 'lesson' => $currentLesson->slug]);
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

        return view('livewire.student.learn-course', compact('completedLessonIds'))
            ->layout('layouts.player');
    }
}

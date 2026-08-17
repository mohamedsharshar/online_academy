<?php

namespace App\Livewire\Teacher\Courses;

use App\Models\Category;
use App\Models\Course;
use App\Models\Grade;
use App\Models\Subject;
use App\Services\CourseService;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;

class CourseForm extends Component
{
    use WithFileUploads;

    public $course;
    public $isEdit = false;

    // Form Fields
    public $title;
    public $slug;
    public $short_description;
    public $full_description;
    public $price = 0;
    public $discount = 0;
    public $is_free = false;
    public $status = 'published';

    public $category_id;
    public $grade_id;
    public $subject_id;

    public $thumbnail;
    public $cover;

    // Existing image previews (for edit mode)
    public $existing_thumbnail;
    public $existing_cover;

    public function mount($courseId = null)
    {
        if ($courseId) {
            $this->isEdit = true;
            $teacher = \App\Models\Teacher::where('user_id', auth()->id())->first();
            $this->course = Course::where('id', $courseId)
                ->where('teacher_id', $teacher ? $teacher->id : auth()->id())
                ->firstOrFail();

            $this->title             = $this->course->title;
            $this->slug              = $this->course->slug;
            $this->short_description = $this->course->short_description;
            $this->full_description  = $this->course->full_description;
            $this->price             = $this->course->price;
            $this->discount          = $this->course->discount;
            $this->is_free           = $this->course->is_free;
            $this->status            = $this->course->status;

            $this->category_id = $this->course->category_id;
            $this->grade_id    = $this->course->grade_id;
            $this->subject_id  = $this->course->subject_id;

            $this->existing_thumbnail = $this->course->thumbnail;
            $this->existing_cover     = $this->course->cover;
        }
    }

    public function updatedTitle($value): void
    {
        if (! $this->isEdit) {
            $this->slug = Str::slug($value);
        }
    }

    public function updatedIsFree($value): void
    {
        if ($value) {
            $this->price    = 0;
            $this->discount = 0;
        }
    }

    public function save(CourseService $courseService): \Illuminate\Http\RedirectResponse
    {
        $this->validate([
            'title'             => 'required|string|max:255',
            'slug'              => 'required|string|max:255|unique:courses,slug,' . ($this->isEdit ? $this->course->id : 'NULL'),
            'short_description' => 'nullable|string|max:500',
            'full_description'  => 'nullable|string',
            'status'            => 'required|in:draft,published',
            'category_id'       => 'nullable|exists:categories,id',
            'grade_id'          => 'nullable|exists:grades,id',
            'subject_id'        => 'nullable|exists:subjects,id',
            'price'             => 'required_if:is_free,false|numeric|min:0',
            'discount'          => 'nullable|numeric|min:0',
            'thumbnail'         => 'nullable|image|max:2048',
            'cover'             => 'nullable|image|max:5120',
        ]);

        $data = [
            'teacher_id'        => auth()->id(),
            'title'             => $this->title,
            'slug'              => $this->slug,
            'short_description' => $this->short_description,
            'full_description'  => $this->full_description,
            'price'             => $this->is_free ? 0 : $this->price,
            'discount'          => $this->is_free ? 0 : ($this->discount ?: 0),
            'is_free'           => $this->is_free,
            'status'            => $this->status,
            'category_id'       => $this->category_id ?: null,
            'grade_id'          => $this->grade_id ?: null,
            'subject_id'        => $this->subject_id ?: null,
        ];

        if ($this->isEdit) {
            $courseService->updateCourse($this->course, $data, $this->thumbnail, $this->cover);
            session()->flash('message', 'تم تحديث الكورس بنجاح.');
        } else {
            $courseService->createCourse($data, $this->thumbnail, $this->cover);
            session()->flash('message', 'تم إنشاء الكورس بنجاح.');
        }

        $this->dispatch('form-saved');

        return redirect()->route('teacher.courses');
    }

    public function render()
    {
        return view('livewire.teacher.courses.course-form', [
            'categories' => Category::all(),
            'grades'     => Grade::all(),
            'subjects'   => $this->grade_id
                ? Subject::where('grade_id', $this->grade_id)->get()
                : collect(),
        ])->layout('layouts.teacher');
    }
}

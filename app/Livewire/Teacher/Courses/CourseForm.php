<?php

namespace App\Livewire\Teacher\Courses;

use App\Enums\CourseStatus;
use App\Models\Category;
use App\Models\Course;
use App\Models\Grade;
use App\Models\Subject;
use App\Services\CourseService;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Computed;

class CourseForm extends Component
{
    use WithFileUploads;

    public ?Course $editingCourse = null;

    public $isEdit = false;

    public $isSubmitting = false;

    // Core Info
    public $title;

    public $slug;

    public $short_description;

    public $full_description;

    // Details
    public $requirements;

    public $objectives;

    public $level = 'all';

    public $language = 'ar';

    public $duration_hours;

    // Pricing & Status
    public $price = 0;

    public $discount = 0;

    public $is_free = false;

    public $status = 'draft';

    // Taxonomy
    public $category_id;

    public $grade_id;

    public $subject_id;

    // Media
    public $thumbnail;

    public $cover;

    public $existing_thumbnail;

    public $existing_cover;

    // SEO
    public $seo_title;

    public $seo_description;

    public $meta_keywords;

    public function mount($courseId = null): void
    {
        if ($courseId instanceof Course) {
            $courseId = $courseId->id;
        }

        if ($courseId) {
            $this->isEdit = true;

            $this->editingCourse = Course::query()
                ->whereKey($courseId)
                ->where('teacher_id', auth()->id())
                ->first();

            if (! $this->editingCourse) {
                abort(403, 'غير مصرح لك بتعديل هذا الكورس.');
            }

            $this->fillFromCourse($this->editingCourse);
        } else {
            $this->status = CourseStatus::DRAFT->value;
        }
    }

    protected function fillFromCourse(Course $course): void
    {
        $this->title = $course->title;
        $this->slug = $course->slug;
        $this->short_description = $course->short_description;
        $this->full_description = $course->full_description;

        $this->requirements = $course->requirements;
        $this->objectives = $course->objectives;
        $this->level = $course->level ?? 'all';
        $this->language = $course->language ?? 'ar';
        $this->duration_hours = $course->duration_hours;

        $this->price = (float) ($course->price ?? 0);
        $this->discount = $course->discount !== null ? (float) $course->discount : 0;
        $this->is_free = (bool) $course->is_free;

        $this->status = $course->getRawOriginal('status') ?? CourseStatus::DRAFT->value;

        $this->category_id = $course->category_id;
        $this->grade_id = $course->grade_id;
        $this->subject_id = $course->subject_id;

        $this->seo_title = $course->seo_title;
        $this->seo_description = $course->seo_description;
        $this->meta_keywords = $course->meta_keywords;

        $this->existing_thumbnail = $course->thumbnail;
        $this->existing_cover = $course->cover;
    }

    protected function messages(): array
    {
        return [
            'price.required_if' => 'حقل السعر مطلوب عندما لا يكون الكورس مجانياً.',
            'price.numeric' => 'يرجى إدخال سعر صالح بالأرقام.',
            'price.min' => 'يجب ألا يقل السعر عن 0 ج.م.',
            'discount.numeric' => 'يرجى إدخال نسبة مئوية صحيحة للخصم.',
            'discount.min' => 'نسبة الخصم لا يمكن أن تقل عن 0%.',
            'discount.max' => 'نسبة الخصم لا يمكن أن تتجاوز 100%. (أدخل نسبة مئوية % مثل 40 وليس مبالغ نقدية).',
        ];
    }

    /**
     * Get the calculated discount amount in EGP based on price and discount percentage.
     */
    #[Computed]
    public function calculatedDiscountAmount(): float
    {
        $price = (float) ($this->price ?: 0);
        $discount = (float) ($this->discount ?: 0);

        if ($price > 0 && $discount > 0 && $discount <= 100) {
            return round($price * ($discount / 100), 2);
        }

        return 0.0;
    }

    /**
     * Get the final course selling price after applying discount percentage.
     */
    #[Computed]
    public function calculatedFinalPrice(): float
    {
        $price = (float) ($this->price ?: 0);
        $discount = (float) ($this->discount ?: 0);

        if ($price > 0 && $discount > 0 && $discount <= 100) {
            return round($price - ($price * ($discount / 100)), 2);
        }

        return round($price, 2);
    }

    /**
     * Quick discount percentage preset selector.
     */
    public function setDiscountPreset(int $percent): void
    {
        $this->discount = $percent;
        $this->validateOnly('discount');
    }

    public function updatedTitle($value): void
    {
        if (! $this->isEdit) {
            $this->slug = Str::slug($value);
        }
    }

    public function updatedPrice(): void
    {
        if (! $this->is_free && $this->price !== '') {
            $this->validateOnly('price');
        }
    }

    public function updatedDiscount(): void
    {
        if (! $this->is_free && $this->discount !== '') {
            $this->validateOnly('discount');
        }
    }

    public function updatedIsFree($value): void
    {
        if ($value) {
            $this->price = 0;
            $this->discount = 0;
            $this->resetValidation(['price', 'discount']);
        }
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:courses,slug,'.($this->isEdit && $this->editingCourse ? $this->editingCourse->id : 'NULL'),
            'short_description' => 'nullable|string|max:500',
            'full_description' => 'nullable|string',
            'requirements' => 'nullable|string',
            'objectives' => 'nullable|string',
            'level' => 'nullable|string|max:50',
            'language' => 'nullable|string|max:10',
            'duration_hours' => 'nullable|numeric|min:0.5',
            'status' => 'required|in:draft,published,hidden,archived',
            'category_id' => 'nullable|exists:categories,id',
            'grade_id' => 'nullable|exists:grades,id',
            'subject_id' => 'nullable|exists:subjects,id',
            'price' => 'required_if:is_free,false|numeric|min:0',
            'discount' => 'nullable|numeric|min:0|max:100',
            'thumbnail' => 'nullable|image|max:2048',
            'cover' => 'nullable|image|max:5120',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:255',
        ];
    }

    public function save(CourseService $courseService)
    {
        $this->isSubmitting = true;

        $this->validate();

        $data = [
            'teacher_id' => auth()->id(),
            'title' => $this->title,
            'slug' => $this->slug,
            'short_description' => $this->short_description,
            'full_description' => $this->full_description,
            'requirements' => $this->requirements,
            'objectives' => $this->objectives,
            'level' => $this->level,
            'language' => $this->language,
            'duration_hours' => $this->duration_hours !== '' ? $this->duration_hours : null,
            'price' => $this->is_free ? 0 : (is_numeric($this->price) ? $this->price : 0),
            'discount' => $this->is_free ? 0 : (is_numeric($this->discount) ? $this->discount : 0),
            'is_free' => $this->is_free,
            'status' => $this->status,
            'category_id' => $this->category_id ?: null,
            'grade_id' => $this->grade_id ?: null,
            'subject_id' => $this->subject_id ?: null,
            'seo_title' => $this->seo_title,
            'seo_description' => $this->seo_description,
            'meta_keywords' => $this->meta_keywords,
        ];

        try {
            if ($this->isEdit) {
                $courseService->updateCourse($this->editingCourse, $data, $this->thumbnail, $this->cover);
                session()->flash('success', 'تم تحديث الكورس بنجاح.');
            } else {
                $courseService->storeCourse($data, $this->thumbnail, $this->cover);
                session()->flash('success', 'تم إنشاء الكورس بنجاح.');
            }

            $this->dispatch('form-saved');

            return redirect()->route('teacher.courses');
        } catch (\Exception $e) {
            $this->isSubmitting = false;
            session()->flash('error', 'حدث خطأ أثناء الحفظ: '.$e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.teacher.courses.course-form', [
            'categories' => Category::all(),
            'grades' => Grade::all(),
            'subjects' => $this->grade_id
                ? Subject::where('grade_id', $this->grade_id)->get()
                : collect(),
        ])->layout('layouts.teacher');
    }
}

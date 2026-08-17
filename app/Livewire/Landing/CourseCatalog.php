<?php

namespace App\Livewire\Landing;

use App\Models\Course;
use App\Models\Grade;
use App\Models\Subject;
use App\Models\Category;
use Livewire\Component;
use Livewire\WithPagination;

class CourseCatalog extends Component
{
    use WithPagination;

    public string $searchQuery = '';
    public array $selectedGrades = [];
    public array $selectedSubjects = [];
    public array $selectedCategories = [];
    public string $priceFilter = 'all';
    public string $sortField = 'latest';

    protected $queryString = [
        'searchQuery' => ['except' => '', 'as' => 'q'],
        'selectedGrades' => ['except' => [], 'as' => 'grades'],
        'selectedSubjects' => ['except' => [], 'as' => 'subjects'],
        'selectedCategories' => ['except' => [], 'as' => 'categories'],
        'priceFilter' => ['except' => 'all', 'as' => 'price'],
        'sortField' => ['except' => 'latest', 'as' => 'sort'],
    ];

    public function updated($property)
    {
        if (in_array($property, ['searchQuery', 'priceFilter', 'sortField']) || str_starts_with($property, 'selectedGrades') || str_starts_with($property, 'selectedSubjects') || str_starts_with($property, 'selectedCategories')) {
            $this->resetPage();
        }
    }

    public function render()
    {
        $grades = Grade::withCount('courses')->get();
        $subjects = Subject::withCount('courses')->get();
        $categories = Category::withCount('courses')->get();

        $coursesQuery = Course::with(['teacher', 'subject', 'grade', 'category'])
            ->where('status', \App\Enums\CourseStatus::PUBLISHED);

        // Text Search
        if (!empty($this->searchQuery)) {
            $coursesQuery->where(function ($query) {
                $query->where('title', 'like', '%' . $this->searchQuery . '%')
                      ->orWhere('short_description', 'like', '%' . $this->searchQuery . '%');
            });
        }

        // Grade Filter
        if (!empty($this->selectedGrades)) {
            $coursesQuery->whereIn('grade_id', $this->selectedGrades);
        }

        // Subject Filter
        if (!empty($this->selectedSubjects)) {
            $coursesQuery->whereIn('subject_id', $this->selectedSubjects);
        }

        // Category Filter
        if (!empty($this->selectedCategories)) {
            $coursesQuery->whereIn('category_id', $this->selectedCategories);
        }

        // Price Filter
        if ($this->priceFilter === 'free') {
            $coursesQuery->where('is_free', true);
        } elseif ($this->priceFilter === 'paid') {
            $coursesQuery->where('is_free', false);
        }

        // Sorting
        switch ($this->sortField) {
            case 'lowest_price':
                $coursesQuery->orderBy('price', 'asc');
                break;
            case 'best_selling':
                $coursesQuery->withCount('enrollments')->orderByDesc('enrollments_count');
                break;
            case 'highest_rated':
                // Assuming we will add ratings later, fallback to latest for now
                $coursesQuery->latest();
                break;
            case 'latest':
            default:
                $coursesQuery->latest();
                break;
        }

        $courses = $coursesQuery->paginate(12);

        return view('livewire.landing.course-catalog', [
            'grades' => $grades,
            'subjects' => $subjects,
            'categories' => $categories,
            'courses' => $courses,
        ])->layout('layouts.marketing');
    }
}

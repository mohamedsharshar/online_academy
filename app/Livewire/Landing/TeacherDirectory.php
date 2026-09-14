<?php

namespace App\Livewire\Landing;

use App\Models\Teacher;
use App\Models\Subject;
use Livewire\Component;
use Livewire\WithPagination;

class TeacherDirectory extends Component
{
    use WithPagination;

    public string $searchQuery = '';
    public array $selectedSubjects = [];
    public string $sortField = 'latest';

    protected $queryString = [
        'searchQuery' => ['except' => '', 'as' => 'q'],
        'selectedSubjects' => ['except' => [], 'as' => 'subjects'],
        'sortField' => ['except' => 'latest', 'as' => 'sort'],
    ];

    public function updated($property)
    {
        if (in_array($property, ['searchQuery', 'sortField']) || str_starts_with($property, 'selectedSubjects')) {
            $this->resetPage();
        }
    }

    public function render()
    {
        // Get subjects that actually have active teachers teaching them
        $subjects = Subject::whereHas('courses', function($query) {
            $query->where('status', \App\Enums\CourseStatus::PUBLISHED);
        })->get();

        $teachersQuery = Teacher::with('user')->where('status', 1);

        // Text Search (By Name or Specialization)
        if (!empty($this->searchQuery)) {
            $teachersQuery->where(function ($query) {
                $query->where('specialization', 'like', '%' . $this->searchQuery . '%')
                      ->orWhereHas('user', function($q) {
                          $q->where('name', 'like', '%' . $this->searchQuery . '%');
                      });
            });
        }

        // Subject Filter: Only show teachers who have published courses in the selected subjects
        if (!empty($this->selectedSubjects)) {
            $teachersQuery->whereHas('courses', function($query) {
                $query->whereIn('subject_id', $this->selectedSubjects)
                      ->where('status', \App\Enums\CourseStatus::PUBLISHED);
            });
        }

        // Sorting
        switch ($this->sortField) {
            case 'highest_rated':
                $teachersQuery->orderBy('rating', 'desc');
                break;
            case 'most_experienced':
                $teachersQuery->orderBy('experience', 'desc');
                break;
            case 'latest':
            default:
                $teachersQuery->latest();
                break;
        }

        $teachers = $teachersQuery->paginate(12);

        return view('livewire.landing.teacher-directory', [
            'subjects' => $subjects,
            'teachers' => $teachers,
        ])->layout('layouts.marketing');
    }
}

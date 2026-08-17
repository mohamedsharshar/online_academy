<?php

namespace App\Livewire\Admin\Subjects;

use Livewire\Component;
use App\Services\SubjectService;
use App\Services\GradeService;
use Livewire\WithPagination;
use Livewire\Attributes\Url;

class SubjectManager extends Component
{
    use WithPagination;

    public $name, $slug, $description, $status = 'active', $grade_id, $subjectId;
    #[Url]
    public $isModalOpen = false;

    public function render(SubjectService $subjectService, GradeService $gradeService)
    {
        $subjects = $subjectService->getAll();
        $grades = $gradeService->getAll();
        return view('livewire.admin.subjects.subject-manager', compact('subjects', 'grades'))
               ->layout('layouts.admin');
    }

    public function openModal()
    {
        $this->resetInputFields();
        $this->isModalOpen = true;
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
        $this->resetInputFields();
    }

    private function resetInputFields()
    {
        $this->name = '';
        $this->slug = '';
        $this->description = '';
        $this->status = 'active';
        $this->grade_id = null;
        $this->subjectId = null;
    }

    public function store(SubjectService $subjectService)
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'grade_id' => 'required|exists:grades,id',
            'status' => 'required|in:active,inactive',
        ]);

        $data = [
            'name' => $this->name,
            'description' => $this->description,
            'grade_id' => $this->grade_id,
            'status' => $this->status,
        ];

        if ($this->subjectId) {
            $subjectService->update($this->subjectId, $data);
            session()->flash('message', 'تم تحديث المادة بنجاح.');
        } else {
            $subjectService->create($data);
            session()->flash('message', 'تم إضافة المادة بنجاح.');
        }

        $this->dispatch('draft-clear'); // Clear localStorage draft
        $this->closeModal();
    }

    public function edit($id, SubjectService $subjectService)
    {
        $subject = $subjectService->findById($id);
        $this->subjectId = $subject->id;
        $this->name = $subject->name;
        $this->slug = $subject->slug;
        $this->description = $subject->description;
        $this->grade_id = $subject->grade_id;
        $this->status = $subject->status;

        $this->isModalOpen = true;
    }

    public function delete($id, SubjectService $subjectService)
    {
        $subjectService->delete($id);
        session()->flash('message', 'تم حذف المادة بنجاح.');
    }
}

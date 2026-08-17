<?php

namespace App\Livewire\Admin\Grades;

use Livewire\Component;
use App\Services\GradeService;
use Livewire\WithPagination;
use Livewire\Attributes\Url;

class GradeManager extends Component
{
    use WithPagination;

    public $name, $slug, $description, $status = 'active', $gradeId;
    #[Url]
    public $isModalOpen = false;

    public function render(GradeService $gradeService)
    {
        $grades = $gradeService->getAll();
        return view('livewire.admin.grades.grade-manager', compact('grades'))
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
        $this->gradeId = null;
    }

    public function store(GradeService $gradeService)
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        $data = [
            'name' => $this->name,
            'description' => $this->description,
            'status' => $this->status,
        ];

        if ($this->gradeId) {
            $gradeService->update($this->gradeId, $data);
            session()->flash('message', 'تم تحديث الصف بنجاح.');
        } else {
            $gradeService->create($data);
            session()->flash('message', 'تم إضافة الصف بنجاح.');
        }

        $this->dispatch('draft-clear'); // Clear localStorage draft
        $this->closeModal();
    }

    public function edit($id, GradeService $gradeService)
    {
        $grade = $gradeService->findById($id);
        $this->gradeId = $grade->id;
        $this->name = $grade->name;
        $this->slug = $grade->slug;
        $this->description = $grade->description;
        $this->status = $grade->status;

        $this->isModalOpen = true;
    }

    public function delete($id, GradeService $gradeService)
    {
        $gradeService->delete($id);
        session()->flash('message', 'تم حذف الصف بنجاح.');
    }
}
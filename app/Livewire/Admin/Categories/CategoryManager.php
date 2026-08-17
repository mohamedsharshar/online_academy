<?php

namespace App\Livewire\Admin\Categories;

use Livewire\Component;
use App\Services\CategoryService;
use Livewire\WithPagination;
use Livewire\Attributes\Url;

class CategoryManager extends Component
{
    use WithPagination;

    public $name, $slug, $description, $status = 'active', $categoryId;
    #[Url]
    public $isModalOpen = false;

    public function render(CategoryService $categoryService)
    {
        $categories = $categoryService->getAll();
        return view('livewire.admin.categories.category-manager', compact('categories'))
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
        $this->categoryId = null;
    }

    public function store(CategoryService $categoryService)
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

        if ($this->categoryId) {
            $categoryService->update($this->categoryId, $data);
            session()->flash('message', 'تم تحديث القسم بنجاح.');
        } else {
            $categoryService->create($data);
            session()->flash('message', 'تم إضافة القسم بنجاح.');
        }

        $this->dispatch('draft-clear'); // Clear localStorage draft
        $this->closeModal();
    }

    public function edit($id, CategoryService $categoryService)
    {
        $category = $categoryService->findById($id);
        $this->categoryId = $category->id;
        $this->name = $category->name;
        $this->slug = $category->slug;
        $this->description = $category->description;
        $this->status = $category->status;

        $this->isModalOpen = true;
    }

    public function delete($id, CategoryService $categoryService)
    {
        $categoryService->delete($id);
        session()->flash('message', 'تم حذف القسم بنجاح.');
    }
}

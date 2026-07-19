<?php

$basePath = __DIR__ . '/../../';

// Folders
$classDirs = [
    $basePath . 'app/Livewire/Admin/Grades',
    $basePath . 'app/Livewire/Admin/Subjects',
    $basePath . 'app/Livewire/Admin/Categories',
    $basePath . 'app/Livewire/Teacher/Courses',
];
$viewDirs = [
    $basePath . 'resources/views/livewire/admin/grades',
    $basePath . 'resources/views/livewire/admin/subjects',
    $basePath . 'resources/views/livewire/admin/categories',
    $basePath . 'resources/views/livewire/teacher/courses',
];

foreach (array_merge($classDirs, $viewDirs) as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

// Scaffold Grade Manager Component Class
$gradeManagerPath = $basePath . 'app/Livewire/Admin/Grades/GradeManager.php';
$gradeManagerContent = <<<PHP
<?php

namespace App\Livewire\Admin\Grades;

use Livewire\Component;
use App\Services\GradeService;
use Livewire\WithPagination;

class GradeManager extends Component
{
    use WithPagination;

    public \$name, \$slug, \$description, \$status = 'active', \$gradeId;
    public \$isModalOpen = false;

    public function render(GradeService \$gradeService)
    {
        \$grades = \$gradeService->getAll();
        return view('livewire.admin.grades.grade-manager', compact('grades'))
               ->layout('layouts.app');
    }

    public function openModal()
    {
        \$this->resetInputFields();
        \$this->isModalOpen = true;
    }

    public function closeModal()
    {
        \$this->isModalOpen = false;
        \$this->resetInputFields();
    }

    private function resetInputFields()
    {
        \$this->name = '';
        \$this->slug = '';
        \$this->description = '';
        \$this->status = 'active';
        \$this->gradeId = null;
    }

    public function store(GradeService \$gradeService)
    {
        \$this->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        \$data = [
            'name' => \$this->name,
            'description' => \$this->description,
            'status' => \$this->status,
        ];

        if (\$this->gradeId) {
            \$gradeService->update(\$this->gradeId, \$data);
            session()->flash('message', 'تم تحديث الصف بنجاح.');
        } else {
            \$gradeService->create(\$data);
            session()->flash('message', 'تم إضافة الصف بنجاح.');
        }

        \$this->closeModal();
    }

    public function edit(\$id, GradeService \$gradeService)
    {
        \$grade = \$gradeService->findById(\$id);
        \$this->gradeId = \$grade->id;
        \$this->name = \$grade->name;
        \$this->slug = \$grade->slug;
        \$this->description = \$grade->description;
        \$this->status = \$grade->status;

        \$this->isModalOpen = true;
    }

    public function delete(\$id, GradeService \$gradeService)
    {
        \$gradeService->delete(\$id);
        session()->flash('message', 'تم حذف الصف بنجاح.');
    }
}
PHP;
file_put_contents($gradeManagerPath, $gradeManagerContent);

// Scaffold Grade Manager View
$gradeViewPath = $basePath . 'resources/views/livewire/admin/grades/grade-manager.blade.php';
$gradeViewContent = <<<BLADE
<div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8" dir="rtl">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-slate-900 dark:text-white">إدارة الصفوف الدراسية</h2>
        <x-ui.button wire:click="openModal" variant="primary">
            إضافة صف جديد
        </x-ui.button>
    </div>

    @if (session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('message') }}</span>
        </div>
    @endif

    <div class="bg-white dark:bg-[#080C14] overflow-hidden shadow-sm sm:rounded-xl border border-slate-200 dark:border-slate-800">
        <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800">
            <thead class="bg-slate-50 dark:bg-[#0A101A]">
                <tr>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">الاسم</th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">الوصف</th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">الحالة</th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">الإجراءات</th>
                </tr>
            </thead>
            <tbody class="bg-white dark:bg-[#080C14] divide-y divide-slate-200 dark:divide-slate-800">
                @forelse(\$grades as \$grade)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-900 dark:text-white">{{ \$grade->name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 dark:text-slate-400">{{ Str::limit(\$grade->description, 30) }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 dark:text-slate-400">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ \$grade->status == 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ \$grade->status == 'active' ? 'نشط' : 'غير نشط' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <button wire:click="edit({{ \$grade->id }})" class="text-sky-600 hover:text-sky-900 dark:text-sky-400 dark:hover:text-sky-300 ml-3">تعديل</button>
                        <button wire:click="delete({{ \$grade->id }})" wire:confirm="هل أنت متأكد من حذف هذا الصف؟" class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300">حذف</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 dark:text-slate-400 text-center">لا توجد صفوف دراسية بعد.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Modal -->
    @if(\$isModalOpen)
    <div class="fixed inset-0 z-[100] flex items-center justify-center overflow-y-auto overflow-x-hidden bg-black/50 backdrop-blur-sm">
        <div class="relative w-full max-w-md p-4">
            <div class="relative bg-white dark:bg-[#080C14] rounded-2xl shadow-2xl border border-slate-200 dark:border-slate-800">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-slate-900 dark:text-white mb-4">{{ \$gradeId ? 'تعديل الصف' : 'إضافة صف جديد' }}</h3>
                    <form wire:submit.prevent="store">
                        <div class="mb-4">
                            <x-ui.label for="name" value="اسم الصف" />
                            <x-ui.input wire:model.defer="name" id="name" type="text" class="w-full mt-1" required />
                            @error('name') <span class="text-red-500 text-xs">{{ \$message }}</span> @enderror
                        </div>
                        <div class="mb-4">
                            <x-ui.label for="description" value="الوصف" />
                            <textarea wire:model.defer="description" id="description" class="w-full mt-1 border-slate-300 dark:border-slate-700 dark:bg-[#080C14] dark:text-white focus:border-sky-500 dark:focus:border-sky-600 focus:ring-sky-500 dark:focus:ring-sky-600 rounded-md shadow-sm" rows="3"></textarea>
                        </div>
                        <div class="mb-4">
                            <x-ui.label for="status" value="الحالة" />
                            <select wire:model.defer="status" id="status" class="w-full mt-1 border-slate-300 dark:border-slate-700 dark:bg-[#080C14] dark:text-white focus:border-sky-500 dark:focus:border-sky-600 focus:ring-sky-500 dark:focus:ring-sky-600 rounded-md shadow-sm">
                                <option value="active">نشط</option>
                                <option value="inactive">غير نشط</option>
                            </select>
                        </div>
                        <div class="flex justify-end gap-2 mt-6">
                            <button type="button" wire:click="closeModal" class="px-4 py-2 bg-slate-200 text-slate-800 rounded-xl hover:bg-slate-300 transition-colors">إلغاء</button>
                            <x-ui.button type="submit" variant="primary">حفظ</x-ui.button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
BLADE;
file_put_contents($gradeViewPath, $gradeViewContent);

echo "Grade Manager correctly scaffolded.\n";

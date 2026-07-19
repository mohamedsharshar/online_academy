<?php

$basePath = __DIR__ . '/../../';

// Scaffold Subject Manager Component Class
$subjectManagerPath = $basePath . 'app/Livewire/Admin/Subjects/SubjectManager.php';
$subjectManagerContent = <<<PHP
<?php

namespace App\Livewire\Admin\Subjects;

use Livewire\Component;
use App\Services\SubjectService;
use App\Services\GradeService;
use Livewire\WithPagination;

class SubjectManager extends Component
{
    use WithPagination;

    public \$name, \$slug, \$description, \$status = 'active', \$grade_id, \$subjectId;
    public \$isModalOpen = false;

    public function render(SubjectService \$subjectService, GradeService \$gradeService)
    {
        \$subjects = \$subjectService->getAll();
        \$grades = \$gradeService->getAll();
        return view('livewire.admin.subjects.subject-manager', compact('subjects', 'grades'))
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
        \$this->grade_id = null;
        \$this->subjectId = null;
    }

    public function store(SubjectService \$subjectService)
    {
        \$this->validate([
            'name' => 'required|string|max:255',
            'grade_id' => 'required|exists:grades,id',
            'status' => 'required|in:active,inactive',
        ]);

        \$data = [
            'name' => \$this->name,
            'description' => \$this->description,
            'grade_id' => \$this->grade_id,
            'status' => \$this->status,
        ];

        if (\$this->subjectId) {
            \$subjectService->update(\$this->subjectId, \$data);
            session()->flash('message', 'تم تحديث المادة بنجاح.');
        } else {
            \$subjectService->create(\$data);
            session()->flash('message', 'تم إضافة المادة بنجاح.');
        }

        \$this->closeModal();
    }

    public function edit(\$id, SubjectService \$subjectService)
    {
        \$subject = \$subjectService->findById(\$id);
        \$this->subjectId = \$subject->id;
        \$this->name = \$subject->name;
        \$this->slug = \$subject->slug;
        \$this->description = \$subject->description;
        \$this->grade_id = \$subject->grade_id;
        \$this->status = \$subject->status;

        \$this->isModalOpen = true;
    }

    public function delete(\$id, SubjectService \$subjectService)
    {
        \$subjectService->delete(\$id);
        session()->flash('message', 'تم حذف المادة بنجاح.');
    }
}
PHP;
file_put_contents($subjectManagerPath, $subjectManagerContent);

// Scaffold Subject Manager View
$subjectViewPath = $basePath . 'resources/views/livewire/admin/subjects/subject-manager.blade.php';
$subjectViewContent = <<<BLADE
<div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8" dir="rtl">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-slate-900 dark:text-white">إدارة المواد الدراسية</h2>
        <x-ui.button wire:click="openModal" variant="primary">
            إضافة مادة جديدة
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
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">الصف الدراسي</th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">الحالة</th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">الإجراءات</th>
                </tr>
            </thead>
            <tbody class="bg-white dark:bg-[#080C14] divide-y divide-slate-200 dark:divide-slate-800">
                @forelse(\$subjects as \$subject)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-900 dark:text-white">{{ \$subject->name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 dark:text-slate-400">{{ \$subject->grade->name ?? 'غير محدد' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 dark:text-slate-400">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ \$subject->status == 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ \$subject->status == 'active' ? 'نشط' : 'غير نشط' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <button wire:click="edit({{ \$subject->id }})" class="text-sky-600 hover:text-sky-900 dark:text-sky-400 dark:hover:text-sky-300 ml-3">تعديل</button>
                        <button wire:click="delete({{ \$subject->id }})" wire:confirm="هل أنت متأكد من حذف هذه المادة؟" class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300">حذف</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 dark:text-slate-400 text-center">لا توجد مواد دراسية بعد.</td>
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
                    <h3 class="text-lg font-medium text-slate-900 dark:text-white mb-4">{{ \$subjectId ? 'تعديل المادة' : 'إضافة مادة جديدة' }}</h3>
                    <form wire:submit.prevent="store">
                        <div class="mb-4">
                            <x-ui.label for="name" value="اسم المادة" />
                            <x-ui.input wire:model.defer="name" id="name" type="text" class="w-full mt-1" required />
                            @error('name') <span class="text-red-500 text-xs">{{ \$message }}</span> @enderror
                        </div>
                        <div class="mb-4">
                            <x-ui.label for="grade_id" value="الصف الدراسي" />
                            <select wire:model.defer="grade_id" id="grade_id" class="w-full mt-1 border-slate-300 dark:border-slate-700 dark:bg-[#080C14] dark:text-white focus:border-sky-500 dark:focus:border-sky-600 focus:ring-sky-500 dark:focus:ring-sky-600 rounded-md shadow-sm" required>
                                <option value="">اختر الصف الدراسي</option>
                                @foreach(\$grades as \$grade)
                                    <option value="{{ \$grade->id }}">{{ \$grade->name }}</option>
                                @endforeach
                            </select>
                            @error('grade_id') <span class="text-red-500 text-xs">{{ \$message }}</span> @enderror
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
file_put_contents($subjectViewPath, $subjectViewContent);

// Scaffold Category Manager Component Class
$categoryManagerPath = $basePath . 'app/Livewire/Admin/Categories/CategoryManager.php';
$categoryManagerContent = <<<PHP
<?php

namespace App\Livewire\Admin\Categories;

use Livewire\Component;
use App\Services\CategoryService;
use Livewire\WithPagination;

class CategoryManager extends Component
{
    use WithPagination;

    public \$name, \$slug, \$description, \$status = 'active', \$categoryId;
    public \$isModalOpen = false;

    public function render(CategoryService \$categoryService)
    {
        \$categories = \$categoryService->getAll();
        return view('livewire.admin.categories.category-manager', compact('categories'))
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
        \$this->categoryId = null;
    }

    public function store(CategoryService \$categoryService)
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

        if (\$this->categoryId) {
            \$categoryService->update(\$this->categoryId, \$data);
            session()->flash('message', 'تم تحديث القسم بنجاح.');
        } else {
            \$categoryService->create(\$data);
            session()->flash('message', 'تم إضافة القسم بنجاح.');
        }

        \$this->closeModal();
    }

    public function edit(\$id, CategoryService \$categoryService)
    {
        \$category = \$categoryService->findById(\$id);
        \$this->categoryId = \$category->id;
        \$this->name = \$category->name;
        \$this->slug = \$category->slug;
        \$this->description = \$category->description;
        \$this->status = \$category->status;

        \$this->isModalOpen = true;
    }

    public function delete(\$id, CategoryService \$categoryService)
    {
        \$categoryService->delete(\$id);
        session()->flash('message', 'تم حذف القسم بنجاح.');
    }
}
PHP;
file_put_contents($categoryManagerPath, $categoryManagerContent);

// Scaffold Category Manager View
$categoryViewPath = $basePath . 'resources/views/livewire/admin/categories/category-manager.blade.php';
$categoryViewContent = <<<BLADE
<div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8" dir="rtl">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-slate-900 dark:text-white">إدارة الأقسام (التصنيفات)</h2>
        <x-ui.button wire:click="openModal" variant="primary">
            إضافة قسم جديد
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
                @forelse(\$categories as \$category)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-900 dark:text-white">{{ \$category->name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 dark:text-slate-400">{{ Str::limit(\$category->description, 30) }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 dark:text-slate-400">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ \$category->status == 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ \$category->status == 'active' ? 'نشط' : 'غير نشط' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <button wire:click="edit({{ \$category->id }})" class="text-sky-600 hover:text-sky-900 dark:text-sky-400 dark:hover:text-sky-300 ml-3">تعديل</button>
                        <button wire:click="delete({{ \$category->id }})" wire:confirm="هل أنت متأكد من حذف هذا القسم؟" class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300">حذف</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 dark:text-slate-400 text-center">لا توجد أقسام بعد.</td>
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
                    <h3 class="text-lg font-medium text-slate-900 dark:text-white mb-4">{{ \$categoryId ? 'تعديل القسم' : 'إضافة قسم جديد' }}</h3>
                    <form wire:submit.prevent="store">
                        <div class="mb-4">
                            <x-ui.label for="name" value="اسم القسم" />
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
file_put_contents($categoryViewPath, $categoryViewContent);


// Scaffold Course Manager Component Class
$courseManagerPath = $basePath . 'app/Livewire/Teacher/Courses/CourseManager.php';
$courseManagerContent = <<<PHP
<?php

namespace App\Livewire\Teacher\Courses;

use Livewire\Component;
use App\Services\CourseService;
use Livewire\WithPagination;

class CourseManager extends Component
{
    use WithPagination;

    public \$search = '';

    public function render(CourseService \$courseService)
    {
        \$courses = \$courseService->search(\$this->search)->paginate(10);
        return view('livewire.teacher.courses.course-manager', compact('courses'))
               ->layout('layouts.app');
    }

    public function delete(\$id, CourseService \$courseService)
    {
        \$courseService->delete(\$id);
        session()->flash('message', 'تم حذف الكورس بنجاح.');
    }
}
PHP;
file_put_contents($courseManagerPath, $courseManagerContent);

// Scaffold Course Manager View
$courseViewPath = $basePath . 'resources/views/livewire/teacher/courses/course-manager.blade.php';
$courseViewContent = <<<BLADE
<div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8" dir="rtl">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-slate-900 dark:text-white">إدارة الكورسات</h2>
        <x-ui.button href="#" variant="primary">
            إضافة كورس جديد
        </x-ui.button>
    </div>

    @if (session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('message') }}</span>
        </div>
    @endif

    <div class="mb-4">
        <x-ui.input wire:model.debounce.500ms="search" type="text" placeholder="ابحث عن كورس..." class="w-full md:w-1/3" />
    </div>

    <div class="bg-white dark:bg-[#080C14] overflow-hidden shadow-sm sm:rounded-xl border border-slate-200 dark:border-slate-800">
        <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800">
            <thead class="bg-slate-50 dark:bg-[#0A101A]">
                <tr>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">الكورس</th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">السعر</th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">الحالة</th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">الإجراءات</th>
                </tr>
            </thead>
            <tbody class="bg-white dark:bg-[#080C14] divide-y divide-slate-200 dark:divide-slate-800">
                @forelse(\$courses as \$course)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-900 dark:text-white">
                        <div class="flex items-center">
                            @if(\$course->thumbnail)
                                <img src="{{ Storage::url(\$course->thumbnail) }}" alt="" class="w-10 h-10 rounded-md object-cover ml-3">
                            @else
                                <div class="w-10 h-10 rounded-md bg-slate-200 dark:bg-slate-700 ml-3 flex items-center justify-center text-slate-500">
                                    <i data-lucide="image" class="w-5 h-5"></i>
                                </div>
                            @endif
                            <span>{{ \$course->title }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 dark:text-slate-400">
                        {{ \$course->is_free ? 'مجاني' : \$course->price . ' ج.م' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 dark:text-slate-400">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ \$course->status == 'published' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                            {{ \$course->status == 'published' ? 'منشور' : 'مسودة' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <button class="text-sky-600 hover:text-sky-900 dark:text-sky-400 dark:hover:text-sky-300 ml-3">تعديل</button>
                        <button wire:click="delete({{ \$course->id }})" wire:confirm="هل أنت متأكد من حذف هذا الكورس؟" class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300">حذف</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 dark:text-slate-400 text-center">لا توجد كورسات بعد.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-3 border-t border-slate-200 dark:border-slate-800">
            {{ \$courses->links() }}
        </div>
    </div>
</div>
BLADE;
file_put_contents($courseViewPath, $courseViewContent);

echo "Subject, Category, and Course Managers Scaffolded Successfully.\n";

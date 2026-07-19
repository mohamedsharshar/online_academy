<?php

$basePath = __DIR__ . '/../../';

// Helper to create directories
function makeDir($path) {
    if (!is_dir($path)) {
        mkdir($path, 0755, true);
    }
}

makeDir($basePath . 'app/Models');
makeDir($basePath . 'app/Repositories');
makeDir($basePath . 'app/Services');
makeDir($basePath . 'app/Policies');
makeDir($basePath . 'app/Http/Requests');
makeDir($basePath . 'app/Events');
makeDir($basePath . 'app/Livewire/Teacher/Lessons');
makeDir($basePath . 'app/Livewire/Teacher/Sections');
makeDir($basePath . 'resources/views/livewire/teacher/lessons');
makeDir($basePath . 'resources/views/livewire/teacher/sections');

// 1. Update Models
$lessonModelPath = $basePath . 'app/Models/Lesson.php';
$lessonContent = <<<PHP
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    use HasFactory;

    protected \$fillable = [
        'course_id', 'section_id', 'title', 'slug', 'lesson_type', 
        'duration', 'preview', 'sort_order', 'description', 
        'short_description', 'status', 'published_at', 
        'scheduled_publish', 'seo_title', 'seo_description'
    ];

    protected \$casts = [
        'preview' => 'boolean',
        'published_at' => 'datetime',
        'scheduled_publish' => 'datetime',
    ];

    public function course()
    {
        return \$this->belongsTo(Course::class);
    }

    public function section()
    {
        return \$this->belongsTo(CourseSection::class);
    }
}
PHP;
file_put_contents($lessonModelPath, $lessonContent);

$sectionModelPath = $basePath . 'app/Models/CourseSection.php';
$sectionContent = <<<PHP
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseSection extends Model
{
    use HasFactory;

    protected \$fillable = [
        'course_id', 'title', 'description', 'sort_order'
    ];

    public function course()
    {
        return \$this->belongsTo(Course::class);
    }

    public function lessons()
    {
        return \$this->hasMany(Lesson::class, 'section_id')->orderBy('sort_order');
    }
}
PHP;
file_put_contents($sectionModelPath, $sectionContent);

// 2. Repositories
$lessonRepoPath = $basePath . 'app/Repositories/LessonRepository.php';
$lessonRepoContent = <<<PHP
<?php

namespace App\Repositories;

use App\Models\Lesson;

class LessonRepository
{
    public function getAllByCourse(\$courseId)
    {
        return Lesson::where('course_id', \$courseId)->orderBy('sort_order')->get();
    }

    public function findById(\$id)
    {
        return Lesson::findOrFail(\$id);
    }

    public function create(array \$data)
    {
        return Lesson::create(\$data);
    }

    public function update(\$id, array \$data)
    {
        \$lesson = \$this->findById(\$id);
        \$lesson->update(\$data);
        return \$lesson;
    }

    public function delete(\$id)
    {
        \$lesson = \$this->findById(\$id);
        return \$lesson->delete();
    }

    public function updateSortOrder(\$id, \$sortOrder, \$sectionId = null)
    {
        \$lesson = \$this->findById(\$id);
        \$lesson->sort_order = \$sortOrder;
        if (\$sectionId) {
            \$lesson->section_id = \$sectionId;
        }
        \$lesson->save();
        return \$lesson;
    }
}
PHP;
file_put_contents($lessonRepoPath, $lessonRepoContent);

$sectionRepoPath = $basePath . 'app/Repositories/SectionRepository.php';
$sectionRepoContent = <<<PHP
<?php

namespace App\Repositories;

use App\Models\CourseSection;

class SectionRepository
{
    public function getAllByCourse(\$courseId)
    {
        return CourseSection::with('lessons')->where('course_id', \$courseId)->orderBy('sort_order')->get();
    }

    public function findById(\$id)
    {
        return CourseSection::findOrFail(\$id);
    }

    public function create(array \$data)
    {
        return CourseSection::create(\$data);
    }

    public function update(\$id, array \$data)
    {
        \$section = \$this->findById(\$id);
        \$section->update(\$data);
        return \$section;
    }

    public function delete(\$id)
    {
        \$section = \$this->findById(\$id);
        return \$section->delete();
    }
}
PHP;
file_put_contents($sectionRepoPath, $sectionRepoContent);

// 3. Services
$lessonServicePath = $basePath . 'app/Services/LessonService.php';
$lessonServiceContent = <<<PHP
<?php

namespace App\Services;

use App\Repositories\LessonRepository;
use Illuminate\Support\Str;

class LessonService
{
    protected \$repository;

    public function __construct(LessonRepository \$repository)
    {
        \$this->repository = \$repository;
    }

    public function create(array \$data)
    {
        if (empty(\$data['slug'])) {
            \$data['slug'] = Str::slug(\$data['title']) . '-' . uniqid();
        }
        return \$this->repository->create(\$data);
    }

    public function update(\$id, array \$data)
    {
        if (isset(\$data['title']) && empty(\$data['slug'])) {
            \$data['slug'] = Str::slug(\$data['title']) . '-' . uniqid();
        }
        return \$this->repository->update(\$id, \$data);
    }

    public function delete(\$id)
    {
        return \$this->repository->delete(\$id);
    }
}
PHP;
file_put_contents($lessonServicePath, $lessonServiceContent);

$lessonSortingPath = $basePath . 'app/Services/LessonSortingService.php';
$lessonSortingContent = <<<PHP
<?php

namespace App\Services;

use App\Repositories\LessonRepository;
use App\Repositories\SectionRepository;

class LessonSortingService
{
    protected \$lessonRepo;
    protected \$sectionRepo;

    public function __construct(LessonRepository \$lessonRepo, SectionRepository \$sectionRepo)
    {
        \$this->lessonRepo = \$lessonRepo;
        \$this->sectionRepo = \$sectionRepo;
    }

    public function reorderLessons(array \$orderedIds, \$sectionId = null)
    {
        foreach (\$orderedIds as \$index => \$id) {
            \$this->lessonRepo->updateSortOrder(\$id, \$index, \$sectionId);
        }
    }
    
    public function reorderSections(array \$orderedIds)
    {
        foreach (\$orderedIds as \$index => \$id) {
            \$this->sectionRepo->update(\$id, ['sort_order' => \$index]);
        }
    }
}
PHP;
file_put_contents($lessonSortingPath, $lessonSortingContent);

// 4. Livewire Components
$lessonManagerClass = $basePath . 'app/Livewire/Teacher/Lessons/LessonManager.php';
$lessonManagerClassContent = <<<PHP
<?php

namespace App\Livewire\Teacher\Lessons;

use Livewire\Component;
use App\Services\LessonService;
use App\Repositories\SectionRepository;
use App\Services\LessonSortingService;

class LessonManager extends Component
{
    public \$courseId;
    public \$sections = [];

    public function mount(\$courseId, SectionRepository \$sectionRepo)
    {
        \$this->courseId = \$courseId;
        \$this->loadSections(\$sectionRepo);
    }

    public function loadSections(SectionRepository \$sectionRepo)
    {
        \$this->sections = \$sectionRepo->getAllByCourse(\$this->courseId);
    }

    public function updateLessonOrder(\$list, LessonSortingService \$sortingService, SectionRepository \$sectionRepo)
    {
        foreach (\$list as \$sectionData) {
            \$sectionId = \$sectionData['value'];
            \$lessonIds = collect(\$sectionData['items'])->pluck('value')->toArray();
            \$sortingService->reorderLessons(\$lessonIds, \$sectionId);
        }
        \$this->loadSections(\$sectionRepo);
        session()->flash('message', 'تم تحديث ترتيب الدروس بنجاح.');
    }

    public function render()
    {
        return view('livewire.teacher.lessons.lesson-manager')->layout('layouts.app');
    }
}
PHP;
file_put_contents($lessonManagerClass, $lessonManagerClassContent);

$lessonManagerView = $basePath . 'resources/views/livewire/teacher/lessons/lesson-manager.blade.php';
$lessonManagerViewContent = <<<BLADE
<div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8" dir="rtl">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-slate-900 dark:text-white">إدارة الدروس والأقسام</h2>
        <div class="flex gap-2">
            <x-ui.button variant="secondary">إضافة قسم</x-ui.button>
            <x-ui.button variant="primary">إضافة درس</x-ui.button>
        </div>
    </div>

    @if (session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
            <span class="block sm:inline">{{ session('message') }}</span>
        </div>
    @endif

    <div class="space-y-6">
        @foreach(\$sections as \$section)
        <div class="bg-white dark:bg-[#080C14] border border-slate-200 dark:border-slate-800 rounded-xl overflow-hidden shadow-sm">
            <div class="bg-slate-50 dark:bg-[#0A101A] px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex justify-between items-center">
                <h3 class="text-lg font-bold text-sahaba-dark dark:text-white">{{ \$section->title }}</h3>
                <div class="flex gap-2">
                    <button class="text-sky-600 hover:text-sky-800 text-sm">تعديل القسم</button>
                </div>
            </div>
            
            <ul class="divide-y divide-slate-100 dark:divide-slate-800" wire:sortable="updateLessonOrder" wire:sortable-group="sections">
                @forelse(\$section->lessons as \$lesson)
                <li wire:sortable.item="{{ \$lesson->id }}" class="px-6 py-4 flex justify-between items-center hover:bg-slate-50 dark:hover:bg-[#0A101A] transition-colors bg-white dark:bg-[#080C14]">
                    <div class="flex items-center gap-3">
                        <div wire:sortable.handle class="cursor-move text-slate-400 hover:text-slate-600">
                            <i data-lucide="grip-vertical" class="w-5 h-5"></i>
                        </div>
                        <div class="flex flex-col">
                            <span class="font-medium text-slate-900 dark:text-slate-100">{{ \$lesson->title }}</span>
                            <span class="text-xs text-slate-500 flex items-center gap-1 mt-1">
                                <i data-lucide="file-video" class="w-3 h-3"></i> {{ \$lesson->lesson_type }}
                            </span>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="px-2 py-1 text-xs rounded-full {{ \$lesson->status == 'published' ? 'bg-green-100 text-green-800' : 'bg-slate-100 text-slate-800' }}">
                            {{ \$lesson->status }}
                        </span>
                        <div class="flex gap-2">
                            <button class="text-sky-600 hover:text-sky-900"><i data-lucide="edit" class="w-4 h-4"></i></button>
                            <button class="text-red-600 hover:text-red-900"><i data-lucide="trash" class="w-4 h-4"></i></button>
                        </div>
                    </div>
                </li>
                @empty
                <li class="px-6 py-8 text-center text-slate-500">لا توجد دروس في هذا القسم.</li>
                @endforelse
            </ul>
        </div>
        @endforeach
    </div>
</div>
BLADE;
file_put_contents($lessonManagerView, $lessonManagerViewContent);

echo "Phase 6 Scaffolding Completed Successfully.\n";

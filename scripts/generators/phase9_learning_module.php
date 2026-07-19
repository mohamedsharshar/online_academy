<?php

$basePath = __DIR__ . '/../../';

function makeDir($path) {
    if (!is_dir($path)) {
        mkdir($path, 0755, true);
    }
}

makeDir($basePath . 'app/Models');
makeDir($basePath . 'app/Repositories');
makeDir($basePath . 'app/Services');
makeDir($basePath . 'app/Livewire/Student/Progress');
makeDir($basePath . 'resources/views/livewire/student/progress');

// 1. Models
$bookmarkModelPath = $basePath . 'app/Models/Bookmark.php';
$bookmarkContent = <<<PHP
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bookmark extends Model
{
    use HasFactory;

    protected \$fillable = [
        'student_id', 'bookmarkable_id', 'bookmarkable_type', 'title', 'url_or_timestamp'
    ];

    public function student()
    {
        return \$this->belongsTo(Student::class);
    }

    public function bookmarkable()
    {
        return \$this->morphTo();
    }
}
PHP;
file_put_contents($bookmarkModelPath, $bookmarkContent);

$noteModelPath = $basePath . 'app/Models/Note.php';
$noteContent = <<<PHP
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    use HasFactory;

    protected \$fillable = [
        'student_id', 'lesson_id', 'content', 'timestamp_reference', 'is_private'
    ];

    protected \$casts = [
        'is_private' => 'boolean',
    ];

    public function student()
    {
        return \$this->belongsTo(Student::class);
    }

    public function lesson()
    {
        return \$this->belongsTo(Lesson::class);
    }
}
PHP;
file_put_contents($noteModelPath, $noteContent);

$recentlyViewedModelPath = $basePath . 'app/Models/RecentlyViewed.php';
$recentlyViewedContent = <<<PHP
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecentlyViewed extends Model
{
    use HasFactory;

    protected \$table = 'recently_viewed';

    protected \$fillable = [
        'student_id', 'viewable_id', 'viewable_type', 'last_viewed_at'
    ];

    protected \$casts = [
        'last_viewed_at' => 'datetime',
    ];

    public function student()
    {
        return \$this->belongsTo(Student::class);
    }

    public function viewable()
    {
        return \$this->morphTo();
    }
}
PHP;
file_put_contents($recentlyViewedModelPath, $recentlyViewedContent);

$learningSessionModelPath = $basePath . 'app/Models/LearningSession.php';
$learningSessionContent = <<<PHP
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LearningSession extends Model
{
    use HasFactory;

    protected \$fillable = [
        'student_id', 'session_date', 'duration_seconds', 'current_streak'
    ];

    protected \$casts = [
        'session_date' => 'date',
    ];

    public function student()
    {
        return \$this->belongsTo(Student::class);
    }
}
PHP;
file_put_contents($learningSessionModelPath, $learningSessionContent);

// 2. Repositories
$historyRepoPath = $basePath . 'app/Repositories/HistoryRepository.php';
$historyRepoContent = <<<PHP
<?php

namespace App\Repositories;

use App\Models\LearningSession;
use Carbon\Carbon;

class HistoryRepository
{
    public function getTodaySession(\$studentId)
    {
        return LearningSession::firstOrCreate([
            'student_id' => \$studentId,
            'session_date' => Carbon::today(),
        ]);
    }
    
    public function getYesterdaySession(\$studentId)
    {
        return LearningSession::where('student_id', \$studentId)
            ->where('session_date', Carbon::yesterday())
            ->first();
    }
}
PHP;
file_put_contents($historyRepoPath, $historyRepoContent);

// 3. Services
$statisticsServicePath = $basePath . 'app/Services/StatisticsService.php';
$statisticsServiceContent = <<<PHP
<?php

namespace App\Services;

use App\Repositories\HistoryRepository;
use Carbon\Carbon;

class StatisticsService
{
    protected \$historyRepo;

    public function __construct(HistoryRepository \$historyRepo)
    {
        \$this->historyRepo = \$historyRepo;
    }

    public function updateStudyTime(\$studentId, \$seconds)
    {
        \$todaySession = \$this->historyRepo->getTodaySession(\$studentId);
        
        // Calculate Streak
        if (\$todaySession->duration_seconds == 0) {
            \$yesterdaySession = \$this->historyRepo->getYesterdaySession(\$studentId);
            \$todaySession->current_streak = \$yesterdaySession ? (\$yesterdaySession->current_streak + 1) : 1;
        }

        \$todaySession->duration_seconds += \$seconds;
        \$todaySession->save();

        return \$todaySession;
    }
}
PHP;
file_put_contents($statisticsServicePath, $statisticsServiceContent);

$continueLearningServicePath = $basePath . 'app/Services/ContinueLearningService.php';
$continueLearningServiceContent = <<<PHP
<?php

namespace App\Services;

use App\Models\Enrollment;

class ContinueLearningService
{
    public function getNextLesson(Enrollment \$enrollment)
    {
        // Simple logic for next lesson
        if (\$enrollment->current_lesson_id) {
            return \$enrollment->currentLesson;
        }
        
        return \$enrollment->course->lessons()->orderBy('sort_order')->first();
    }
}
PHP;
file_put_contents($continueLearningServicePath, $continueLearningServiceContent);


// 4. Livewire Components
$continueLearningClassPath = $basePath . 'app/Livewire/Student/Progress/ContinueLearning.php';
$continueLearningClassContent = <<<PHP
<?php

namespace App\Livewire\Student\Progress;

use Livewire\Component;
use App\Models\Enrollment;
use App\Services\ContinueLearningService;

class ContinueLearning extends Component
{
    public \$enrollment;
    public \$nextLesson;

    public function mount(Enrollment \$enrollment, ContinueLearningService \$service)
    {
        \$this->enrollment = \$enrollment;
        \$this->nextLesson = \$service->getNextLesson(\$enrollment);
    }

    public function render()
    {
        return view('livewire.student.progress.continue-learning');
    }
}
PHP;
file_put_contents($continueLearningClassPath, $continueLearningClassContent);

$continueLearningViewPath = $basePath . 'resources/views/livewire/student/progress/continue-learning.blade.php';
$continueLearningViewContent = <<<BLADE
<div class="bg-white dark:bg-[#080C14] rounded-xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm flex items-center justify-between" dir="rtl">
    <div class="flex items-center gap-4">
        <div class="w-14 h-14 rounded-full bg-sky-100 dark:bg-sky-900/30 flex items-center justify-center text-sky-600 dark:text-sky-400">
            <i data-lucide="play" class="w-6 h-6 ml-1"></i>
        </div>
        <div>
            <p class="text-sm text-slate-500 dark:text-slate-400 font-medium">متابعة التعلم</p>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white">{{ \$nextLesson ? \$nextLesson->title : 'الكورس مكتمل' }}</h3>
            @if(\$nextLesson)
            <p class="text-xs text-slate-400 mt-1">كورس: {{ \$enrollment->course->title }}</p>
            @endif
        </div>
    </div>
    
    @if(\$nextLesson)
    <x-ui.button variant="primary" class="gap-2">
        استئناف الدرس
        <i data-lucide="arrow-left" class="w-4 h-4"></i>
    </x-ui.button>
    @else
    <x-ui.button variant="secondary" class="gap-2">
        تحميل الشهادة
        <i data-lucide="award" class="w-4 h-4"></i>
    </x-ui.button>
    @endif
</div>
BLADE;
file_put_contents($continueLearningViewPath, $continueLearningViewContent);

$learningStatisticsClassPath = $basePath . 'app/Livewire/Student/Progress/LearningStatistics.php';
$learningStatisticsClassContent = <<<PHP
<?php

namespace App\Livewire\Student\Progress;

use Livewire\Component;

class LearningStatistics extends Component
{
    public \$streak = 5;
    public \$hoursStudied = 12;

    public function render()
    {
        return view('livewire.student.progress.learning-statistics');
    }
}
PHP;
file_put_contents($learningStatisticsClassPath, $learningStatisticsClassContent);

$learningStatisticsViewPath = $basePath . 'resources/views/livewire/student/progress/learning-statistics.blade.php';
$learningStatisticsViewContent = <<<BLADE
<div class="grid grid-cols-2 md:grid-cols-4 gap-4" dir="rtl">
    <div class="bg-white dark:bg-[#080C14] rounded-xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm text-center">
        <div class="inline-flex w-12 h-12 rounded-full bg-orange-100 dark:bg-orange-900/30 items-center justify-center text-orange-600 dark:text-orange-400 mb-3">
            <i data-lucide="flame" class="w-6 h-6"></i>
        </div>
        <h4 class="text-2xl font-bold text-slate-900 dark:text-white">{{ \$streak }} أيام</h4>
        <p class="text-sm text-slate-500">سلسلة التعلم</p>
    </div>
    <div class="bg-white dark:bg-[#080C14] rounded-xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm text-center">
        <div class="inline-flex w-12 h-12 rounded-full bg-indigo-100 dark:bg-indigo-900/30 items-center justify-center text-indigo-600 dark:text-indigo-400 mb-3">
            <i data-lucide="clock" class="w-6 h-6"></i>
        </div>
        <h4 class="text-2xl font-bold text-slate-900 dark:text-white">{{ \$hoursStudied }} ساعة</h4>
        <p class="text-sm text-slate-500">إجمالي وقت التعلم</p>
    </div>
</div>
BLADE;
file_put_contents($learningStatisticsViewPath, $learningStatisticsViewContent);


echo "Phase 9 Generation Completed.\n";

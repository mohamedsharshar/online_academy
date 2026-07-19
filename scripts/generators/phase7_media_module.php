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
makeDir($basePath . 'app/Livewire/Teacher/Media');
makeDir($basePath . 'resources/views/livewire/teacher/media');

// 1. Models
$videoModelPath = $basePath . 'app/Models/Video.php';
$videoContent = <<<PHP
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    use HasFactory;

    protected \$fillable = [
        'lesson_id', 'course_id', 'title', 'provider', 'video_url', 'video_key',
        'duration', 'resolution', 'file_size', 'thumbnail', 'language',
        'visibility', 'status', 'type', 'watermark', 'allow_download', 'require_watermark'
    ];

    protected \$casts = [
        'watermark' => 'boolean',
        'allow_download' => 'boolean',
        'require_watermark' => 'boolean',
    ];

    public function lesson()
    {
        return \$this->belongsTo(Lesson::class);
    }

    public function course()
    {
        return \$this->belongsTo(Course::class);
    }

    public function subtitles()
    {
        return \$this->hasMany(Subtitle::class);
    }
}
PHP;
file_put_contents($videoModelPath, $videoContent);

$subtitleModelPath = $basePath . 'app/Models/Subtitle.php';
$subtitleContent = <<<PHP
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subtitle extends Model
{
    use HasFactory;

    protected \$fillable = [
        'video_id', 'language', 'file_path', 'is_default'
    ];

    protected \$casts = [
        'is_default' => 'boolean',
    ];

    public function video()
    {
        return \$this->belongsTo(Video::class);
    }
}
PHP;
file_put_contents($subtitleModelPath, $subtitleContent);

$lessonProgressModelPath = $basePath . 'app/Models/LessonProgress.php';
$lessonProgressContent = <<<PHP
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LessonProgress extends Model
{
    use HasFactory;

    protected \$fillable = [
        'student_id', 'lesson_id', 'completed', 'watch_time', 'last_position',
        'completion_percentage', 'started_at', 'completed_at'
    ];

    protected \$casts = [
        'completed' => 'boolean',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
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
file_put_contents($lessonProgressModelPath, $lessonProgressContent);

// 2. Repositories
$videoRepoPath = $basePath . 'app/Repositories/VideoRepository.php';
$videoRepoContent = <<<PHP
<?php

namespace App\Repositories;

use App\Models\Video;

class VideoRepository
{
    public function getAllByCourse(\$courseId)
    {
        return Video::where('course_id', \$courseId)
                    ->orWhereHas('lesson', function(\$q) use (\$courseId) {
                        \$q->where('course_id', \$courseId);
                    })->get();
    }

    public function findById(\$id)
    {
        return Video::findOrFail(\$id);
    }

    public function create(array \$data)
    {
        return Video::create(\$data);
    }

    public function update(\$id, array \$data)
    {
        \$video = \$this->findById(\$id);
        \$video->update(\$data);
        return \$video;
    }

    public function delete(\$id)
    {
        \$video = \$this->findById(\$id);
        return \$video->delete();
    }
}
PHP;
file_put_contents($videoRepoPath, $videoRepoContent);

$watchHistoryRepoPath = $basePath . 'app/Repositories/WatchHistoryRepository.php';
$watchHistoryRepoContent = <<<PHP
<?php

namespace App\Repositories;

use App\Models\LessonProgress;

class WatchHistoryRepository
{
    public function findByStudentAndLesson(\$studentId, \$lessonId)
    {
        return LessonProgress::firstOrCreate(
            ['student_id' => \$studentId, 'lesson_id' => \$lessonId]
        );
    }

    public function updateProgress(\$progressId, array \$data)
    {
        \$progress = LessonProgress::findOrFail(\$progressId);
        \$progress->update(\$data);
        return \$progress;
    }
}
PHP;
file_put_contents($watchHistoryRepoPath, $watchHistoryRepoContent);

// 3. Services
$videoServicePath = $basePath . 'app/Services/VideoService.php';
$videoServiceContent = <<<PHP
<?php

namespace App\Services;

use App\Repositories\VideoRepository;

class VideoService
{
    protected \$repository;

    public function __construct(VideoRepository \$repository)
    {
        \$this->repository = \$repository;
    }

    public function create(array \$data)
    {
        // Add business logic (e.g. check external URLs)
        return \$this->repository->create(\$data);
    }

    public function update(\$id, array \$data)
    {
        return \$this->repository->update(\$id, \$data);
    }

    public function delete(\$id)
    {
        return \$this->repository->delete(\$id);
    }
}
PHP;
file_put_contents($videoServicePath, $videoServiceContent);

$playerServicePath = $basePath . 'app/Services/PlayerService.php';
$playerServiceContent = <<<PHP
<?php

namespace App\Services;

use App\Models\Video;
use Illuminate\Support\Facades\URL;

class PlayerService
{
    public function generateSignedUrl(Video \$video)
    {
        if (\$video->provider === 'local') {
            return URL::temporarySignedRoute(
                'stream.video', now()->addMinutes(120), ['video' => \$video->id]
            );
        }
        
        // Return raw URL for external/youtube for now
        return \$video->video_url;
    }
}
PHP;
file_put_contents($playerServicePath, $playerServiceContent);

$progressServicePath = $basePath . 'app/Services/ProgressService.php';
$progressServiceContent = <<<PHP
<?php

namespace App\Services;

use App\Repositories\WatchHistoryRepository;
use App\Models\Video;

class ProgressService
{
    protected \$repository;

    public function __construct(WatchHistoryRepository \$repository)
    {
        \$this->repository = \$repository;
    }

    public function syncProgress(\$studentId, \$lessonId, \$currentPosition, \$videoDuration)
    {
        \$progress = \$this->repository->findByStudentAndLesson(\$studentId, \$lessonId);
        
        \$percentage = (\$videoDuration > 0) ? min(100, round((\$currentPosition / \$videoDuration) * 100)) : 0;
        
        \$data = [
            'last_position' => \$currentPosition,
            'completion_percentage' => \$percentage,
            'watch_time' => \$progress->watch_time + 5, // assuming synced every 5 sec
        ];

        if (!\$progress->started_at) {
            \$data['started_at'] = now();
        }

        if (\$percentage >= 90 && !\$progress->completed) {
            \$data['completed'] = true;
            \$data['completed_at'] = now();
        }

        return \$this->repository->updateProgress(\$progress->id, \$data);
    }
}
PHP;
file_put_contents($progressServicePath, $progressServiceContent);


// 4. Livewire Components
$videoManagerClassPath = $basePath . 'app/Livewire/Teacher/Media/VideoManager.php';
$videoManagerClassContent = <<<PHP
<?php

namespace App\Livewire\Teacher\Media;

use Livewire\Component;
use App\Services\VideoService;
use App\Repositories\VideoRepository;

class VideoManager extends Component
{
    public \$courseId;
    public \$videos = [];

    public function mount(\$courseId, VideoRepository \$videoRepo)
    {
        \$this->courseId = \$courseId;
        \$this->videos = \$videoRepo->getAllByCourse(\$courseId);
    }

    public function render()
    {
        return view('livewire.teacher.media.video-manager')->layout('layouts.app');
    }
}
PHP;
file_put_contents($videoManagerClassPath, $videoManagerClassContent);

$videoManagerViewPath = $basePath . 'resources/views/livewire/teacher/media/video-manager.blade.php';
$videoManagerViewContent = <<<BLADE
<div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8" dir="rtl">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-slate-900 dark:text-white">مكتبة الميديا والفيديوهات</h2>
        <x-ui.button variant="primary">
            إضافة فيديو جديد
        </x-ui.button>
    </div>

    <div class="bg-white dark:bg-[#080C14] overflow-hidden shadow-sm sm:rounded-xl border border-slate-200 dark:border-slate-800">
        <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800">
            <thead class="bg-slate-50 dark:bg-[#0A101A]">
                <tr>
                    <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">الفيديو</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">المزود</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">المدة</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">الدرس المرتبط</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">الحالة</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">الإجراءات</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                @forelse(\$videos as \$video)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="w-16 h-10 bg-slate-200 dark:bg-slate-800 rounded flex items-center justify-center text-slate-400">
                                <i data-lucide="play-circle" class="w-5 h-5"></i>
                            </div>
                            <div class="ml-3 mr-3">
                                <div class="text-sm font-medium text-slate-900 dark:text-white">{{ \$video->title ?? 'فيديو بدون عنوان' }}</div>
                                <div class="text-xs text-slate-500">{{ \$video->type }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">{{ \$video->provider }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">{{ \$video->duration ? gmdate("H:i:s", \$video->duration) : '--:--' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">{{ \$video->lesson ? \$video->lesson->title : 'مرفق بالكورس (مقدمة)' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                            {{ \$video->status }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <button class="text-sky-600 hover:text-sky-900 dark:text-sky-400 ml-3">إعدادات المشغل</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-slate-500">لا توجد فيديوهات مضافة بعد.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
BLADE;
file_put_contents($videoManagerViewPath, $videoManagerViewContent);

echo "Phase 7 Generation Completed.\n";

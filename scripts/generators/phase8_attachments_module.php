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
makeDir($basePath . 'app/Livewire/Teacher/Attachments');
makeDir($basePath . 'resources/views/livewire/teacher/attachments');

// 1. Models
$attachmentModelPath = $basePath . 'app/Models/Attachment.php';
$attachmentContent = <<<PHP
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attachment extends Model
{
    use HasFactory;

    protected \$fillable = [
        'course_id', 'lesson_id', 'title', 'description', 'type', 'sort_order',
        'is_downloadable', 'visibility', 'original_name', 'generated_name',
        'extension', 'mime_type', 'disk', 'file_path', 'checksum', 'file_size',
        'uploaded_by'
    ];

    protected \$casts = [
        'is_downloadable' => 'boolean',
    ];

    public function course()
    {
        return \$this->belongsTo(Course::class);
    }

    public function lesson()
    {
        return \$this->belongsTo(Lesson::class);
    }

    public function uploader()
    {
        return \$this->belongsTo(User::class, 'uploaded_by');
    }
}
PHP;
file_put_contents($attachmentModelPath, $attachmentContent);

// 2. Repositories
$attachmentRepoPath = $basePath . 'app/Repositories/AttachmentRepository.php';
$attachmentRepoContent = <<<PHP
<?php

namespace App\Repositories;

use App\Models\Attachment;

class AttachmentRepository
{
    public function getByCourse(\$courseId)
    {
        return Attachment::where('course_id', \$courseId)
            ->orWhereHas('lesson', function(\$q) use (\$courseId) {
                \$q->where('course_id', \$courseId);
            })->orderBy('sort_order')->get();
    }

    public function findById(\$id)
    {
        return Attachment::findOrFail(\$id);
    }

    public function create(array \$data)
    {
        return Attachment::create(\$data);
    }

    public function delete(\$id)
    {
        return \$this->findById(\$id)->delete();
    }
}
PHP;
file_put_contents($attachmentRepoPath, $attachmentRepoContent);

// 3. Services
$attachmentServicePath = $basePath . 'app/Services/AttachmentService.php';
$attachmentServiceContent = <<<PHP
<?php

namespace App\Services;

use App\Repositories\AttachmentRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AttachmentService
{
    protected \$repository;

    public function __construct(AttachmentRepository \$repository)
    {
        \$this->repository = \$repository;
    }

    public function uploadAndCreate(UploadedFile \$file, array \$data)
    {
        \$disk = 'local';
        \$path = \$file->store('attachments', \$disk);
        
        \$data = array_merge(\$data, [
            'original_name' => \$file->getClientOriginalName(),
            'generated_name' => basename(\$path),
            'extension' => \$file->getClientOriginalExtension(),
            'mime_type' => \$file->getClientMimeType(),
            'file_size' => \$file->getSize(),
            'disk' => \$disk,
            'file_path' => \$path,
            'checksum' => md5_file(\$file->getRealPath()),
        ]);

        return \$this->repository->create(\$data);
    }
}
PHP;
file_put_contents($attachmentServicePath, $attachmentServiceContent);

$pdfServicePath = $basePath . 'app/Services/PdfService.php';
$pdfServiceContent = <<<PHP
<?php

namespace App\Services;

class PdfService
{
    public function extractMetadata(\$path)
    {
        // Future logic for extracting PDF page count, etc.
        return [];
    }
}
PHP;
file_put_contents($pdfServicePath, $pdfServiceContent);

$filePreviewServicePath = $basePath . 'app/Services/FilePreviewService.php';
$filePreviewServiceContent = <<<PHP
<?php

namespace App\Services;

class FilePreviewService
{
    public function getIconForType(\$type)
    {
        return match(\$type) {
            'pdf' => 'file-text',
            'image' => 'image',
            'archive' => 'archive',
            default => 'file',
        };
    }
}
PHP;
file_put_contents($filePreviewServicePath, $filePreviewServiceContent);

$downloadServicePath = $basePath . 'app/Services/DownloadService.php';
$downloadServiceContent = <<<PHP
<?php

namespace App\Services;

use App\Models\Attachment;
use Illuminate\Support\Facades\Storage;

class DownloadService
{
    public function download(Attachment \$attachment)
    {
        if (!\$attachment->is_downloadable) {
            abort(403, 'Downloading is disabled for this file.');
        }

        return Storage::disk(\$attachment->disk)->download(
            \$attachment->file_path, 
            \$attachment->original_name
        );
    }
}
PHP;
file_put_contents($downloadServicePath, $downloadServiceContent);

$securityServicePath = $basePath . 'app/Services/DocumentSecurityService.php';
$securityServiceContent = <<<PHP
<?php

namespace App\Services;

use App\Models\Attachment;
use Illuminate\Support\Facades\URL;

class DocumentSecurityService
{
    public function generateSignedUrl(Attachment \$attachment)
    {
        return URL::temporarySignedRoute(
            'attachments.view', now()->addMinutes(60), ['attachment' => \$attachment->id]
        );
    }
}
PHP;
file_put_contents($securityServicePath, $securityServiceContent);


// 4. Livewire Components
$docManagerClassPath = $basePath . 'app/Livewire/Teacher/Attachments/DocumentManager.php';
$docManagerClassContent = <<<PHP
<?php

namespace App\Livewire\Teacher\Attachments;

use Livewire\Component;
use App\Services\AttachmentService;
use App\Repositories\AttachmentRepository;

class DocumentManager extends Component
{
    public \$courseId;
    public \$attachments = [];

    public function mount(\$courseId, AttachmentRepository \$repo)
    {
        \$this->courseId = \$courseId;
        \$this->attachments = \$repo->getByCourse(\$courseId);
    }

    public function render()
    {
        return view('livewire.teacher.attachments.document-manager')->layout('layouts.app');
    }
}
PHP;
file_put_contents($docManagerClassPath, $docManagerClassContent);

$docManagerViewPath = $basePath . 'resources/views/livewire/teacher/attachments/document-manager.blade.php';
$docManagerViewContent = <<<BLADE
<div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8" dir="rtl">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-slate-900 dark:text-white">إدارة المرفقات والملفات</h2>
        <x-ui.button variant="primary">
            رفع ملف جديد
        </x-ui.button>
    </div>

    <div class="bg-white dark:bg-[#080C14] overflow-hidden shadow-sm sm:rounded-xl border border-slate-200 dark:border-slate-800">
        <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800">
            <thead class="bg-slate-50 dark:bg-[#0A101A]">
                <tr>
                    <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">الملف</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">النوع</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">الحجم</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">الدرس المرتبط</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">إمكانية التحميل</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">الإجراءات</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                @forelse(\$attachments as \$file)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-slate-100 dark:bg-slate-800 rounded flex items-center justify-center text-slate-400">
                                <i data-lucide="file-text" class="w-5 h-5"></i>
                            </div>
                            <div class="ml-3 mr-3">
                                <div class="text-sm font-medium text-slate-900 dark:text-white">{{ \$file->title }}</div>
                                <div class="text-xs text-slate-500 truncate w-48">{{ \$file->original_name }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 uppercase">{{ \$file->extension }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">{{ round(\$file->file_size / 1024, 2) }} KB</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">{{ \$file->lesson ? \$file->lesson->title : 'مرفق بالكورس' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if(\$file->is_downloadable)
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">مسموح</span>
                        @else
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">ممنوع</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <button class="text-sky-600 hover:text-sky-900 dark:text-sky-400 ml-3">معاينة</button>
                        <button class="text-rose-600 hover:text-rose-900 dark:text-rose-400">حذف</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-slate-500">لا توجد ملفات مرفقة بعد.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
BLADE;
file_put_contents($docManagerViewPath, $docManagerViewContent);

echo "Phase 8 Generation Completed.\n";

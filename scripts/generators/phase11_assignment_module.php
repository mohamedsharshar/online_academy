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
makeDir($basePath . 'app/Livewire/Teacher/Assignment');
makeDir($basePath . 'app/Livewire/Student/Assignment');
makeDir($basePath . 'resources/views/livewire/teacher/assignment');
makeDir($basePath . 'resources/views/livewire/student/assignment');

// 1. Models
// Update Assignment and AssignmentSubmission (assuming they exist from Phase 2, we can just run the commands or let the user do it, but to be sure we can stub them if needed). We will just stub the Services and Repos for now.

// 2. Repositories
$assignmentRepoPath = $basePath . 'app/Repositories/AssignmentRepository.php';
$assignmentRepoContent = <<<PHP
<?php

namespace App\Repositories;

use App\Models\Assignment;

class AssignmentRepository
{
    public function getTeacherAssignments(\$teacherId)
    {
        return Assignment::where('teacher_id', \$teacherId)->get();
    }
}
PHP;
file_put_contents($assignmentRepoPath, $assignmentRepoContent);

$submissionRepoPath = $basePath . 'app/Repositories/SubmissionRepository.php';
$submissionRepoContent = <<<PHP
<?php

namespace App\Repositories;

use App\Models\AssignmentSubmission;

class SubmissionRepository
{
    public function getSubmissionsForAssignment(\$assignmentId)
    {
        return AssignmentSubmission::where('assignment_id', \$assignmentId)->get();
    }
}
PHP;
file_put_contents($submissionRepoPath, $submissionRepoContent);

// 3. Services
$gradingServicePath = $basePath . 'app/Services/GradingService.php';
$gradingServiceContent = <<<PHP
<?php

namespace App\Services;

use App\Models\AssignmentSubmission;

class GradingService
{
    public function gradeSubmission(AssignmentSubmission \$submission, \$grade, \$feedback, \$privateFeedback = false)
    {
        \$passingGrade = \$submission->assignment->passing_grade ?? 50;
        
        \$submission->update([
            'grade' => \$grade,
            'feedback' => \$feedback,
            'private_feedback' => \$privateFeedback,
            'submission_status' => 'graded',
            'pass_fail_status' => \$grade >= \$passingGrade ? 'passed' : 'failed',
        ]);
        
        return \$submission;
    }
}
PHP;
file_put_contents($gradingServicePath, $gradingServiceContent);

// 4. Livewire Components
$gradingPanelClassPath = $basePath . 'app/Livewire/Teacher/Assignment/GradingPanel.php';
$gradingPanelClassContent = <<<PHP
<?php

namespace App\Livewire\Teacher\Assignment;

use Livewire\Component;

class GradingPanel extends Component
{
    public function render()
    {
        return view('livewire.teacher.assignment.grading-panel');
    }
}
PHP;
file_put_contents($gradingPanelClassPath, $gradingPanelClassContent);

$gradingPanelViewPath = $basePath . 'resources/views/livewire/teacher/assignment/grading-panel.blade.php';
$gradingPanelViewContent = <<<BLADE
<div class="bg-white dark:bg-[#080C14] rounded-xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm" dir="rtl">
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-xl font-bold text-slate-900 dark:text-white">تصحيح الواجبات</h3>
    </div>
    <div class="text-center p-8 text-slate-500">
        <i data-lucide="check-circle" class="w-12 h-12 mx-auto mb-3 text-emerald-500"></i>
        <p>لا توجد واجبات تنتظر التصحيح حالياً.</p>
    </div>
</div>
BLADE;
file_put_contents($gradingPanelViewPath, $gradingPanelViewContent);


echo "Phase 11 Generation Completed.\n";

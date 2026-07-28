<?php

namespace App\Livewire\Student;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class SubmitAssignment extends Component
{
    use WithFileUploads;

    public $assignment;
    public $submission;
    public $newFiles = [];
    public $feedback = '';

    public function mount(Assignment $assignment)
    {
        $this->assignment = $assignment;
        $student = Auth::user()->student;

        // Check enrollment
        $enrolledCourseIds = $student->enrollments()->pluck('course_id')->toArray();
        if (!in_array($assignment->course_id, $enrolledCourseIds)) {
            abort(403, 'غير مصرح لك بالوصول لهذا الواجب.');
        }

        $this->submission = AssignmentSubmission::firstOrCreate(
            ['assignment_id' => $assignment->id, 'student_id' => $student->id],
            ['file' => [], 'feedback' => '']
        );

        $this->feedback = $this->submission->feedback;
    }

    public function deleteFile($index)
    {
        if ($this->submission->grade !== null) {
            $this->dispatch('notify', ['message' => 'لا يمكن تعديل الملفات بعد التقييم.', 'type' => 'error']);
            return;
        }

        $files = $this->submission->file ?? [];
        if (isset($files[$index])) {
            Storage::disk('local')->delete($files[$index]['path']);
            unset($files[$index]);
            
            $this->submission->update([
                'file' => array_values($files)
            ]);
            
            $this->dispatch('notify', ['message' => 'تم حذف الملف بنجاح.', 'type' => 'success']);
        }
    }

    public function saveSubmission()
    {
        if ($this->submission->grade !== null) {
            $this->dispatch('notify', ['message' => 'لا يمكن تعديل الواجب بعد التقييم.', 'type' => 'error']);
            return;
        }

        $this->validate([
            'newFiles.*' => 'nullable|file|max:10240|mimes:pdf,doc,docx,jpg,jpeg,png,zip,rar',
            'feedback' => 'nullable|string|max:1000',
        ], [
            'newFiles.*.max' => 'حجم الملف يجب ألا يتجاوز 10 ميجابايت.',
            'newFiles.*.mimes' => 'صيغة الملف غير مدعومة.',
        ]);

        $currentFiles = $this->submission->file ?? [];

        if (!empty($this->newFiles)) {
            foreach ($this->newFiles as $file) {
                $name = $file->getClientOriginalName();
                $size = $file->getSize();
                $mime = $file->getMimeType();
                $path = $file->store('assignments', 'local');
                
                $currentFiles[] = [
                    'path' => $path,
                    'name' => $name,
                    'size' => $size,
                    'mime' => $mime
                ];
            }
        }

        $this->submission->update([
            'file' => $currentFiles,
            'feedback' => $this->feedback,
            'submitted_at' => count($currentFiles) > 0 ? now() : null,
        ]);

        $this->newFiles = [];

        $this->dispatch('notify', ['message' => 'تم حفظ التعديلات بنجاح!', 'type' => 'success']);
    }

    public function render()
    {
        return view('livewire.student.submit-assignment')->layout('layouts.student');
    }
}

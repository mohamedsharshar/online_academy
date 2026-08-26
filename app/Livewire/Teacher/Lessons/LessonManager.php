<?php

namespace App\Livewire\Teacher\Lessons;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Course;
use App\Models\CourseSection;
use App\Models\Lesson;
use App\Models\Video;
use App\Models\Attachment;
use App\Repositories\SectionRepository;
use App\Services\LessonSortingService;
use Illuminate\Support\Str;

class LessonManager extends Component
{
    use WithFileUploads;
    public $courseId;
    public $courseTitle;
    public $sections = [];

    // Section Modal
    #[Url]
    public $showSectionModal = false;
    public $editSectionId = null;
    public $sectionTitle = '';
    public $sectionDescription = '';

    // Lesson Modal
    #[Url]
    public $showLessonModal = false;
    public $editLessonId = null;
    public $lessonTitle = '';
    public $lessonSectionId = '';
    public $lessonType = 'video';
    public $lessonDescription = '';
    
    // Video Details
    public $lessonDuration = '';
    public $videoProvider = 'youtube'; // youtube, vimeo, local
    public $videoUrl = '';
    public $videoFile;

    // Attachments
    public $newAttachments = [];
    public $existingAttachments = [];

    // Preview Modal
    #[Url]
    public $showPreviewModal = false;
    public $previewLessonData = null;

    // Delete Modal
    public $showDeleteModal = false;
    public $deleteType = ''; // 'section' or 'lesson'
    public $deleteId = null;

    public function mount($courseId, SectionRepository $sectionRepo)
    {
        $this->courseId = $courseId;
        
        $course = Course::findOrFail($courseId);
        
        // Authorization check
        $teacherId = auth()->id();
        if ($course->teacher_id !== $teacherId) {
            abort(403, 'Unauthorized access to this course.');
        }

        $this->courseTitle = $course->title;
        $this->loadSections($sectionRepo);
    }

    public function loadSections(SectionRepository $sectionRepo)
    {
        $this->sections = $sectionRepo->getAllByCourse($this->courseId);
    }

    public function updateLessonOrder($list, LessonSortingService $sortingService, SectionRepository $sectionRepo)
    {
        // Extract section IDs and update section order
        $sectionIds = collect($list)->pluck('value')->toArray();
        if(!empty($sectionIds)) {
            $sortingService->reorderSections($sectionIds);
        }

        foreach ($list as $sectionData) {
            $sectionId = $sectionData['value'];
            $lessonIds = collect($sectionData['items'] ?? [])->pluck('value')->toArray();
            
            if(!empty($lessonIds)) {
                $sortingService->reorderLessons($lessonIds, $sectionId);
            }
        }
        $this->loadSections($sectionRepo);
        session()->flash('message', 'تم تحديث الترتيب بنجاح.');
    }

    public function openSectionModal()
    {
        $this->resetValidation();
        $this->editSectionId = null;
        $this->sectionTitle = '';
        $this->sectionDescription = '';
        $this->showSectionModal = true;
    }

    public function editSection($id)
    {
        $this->resetValidation();
        $section = CourseSection::findOrFail($id);
        $this->editSectionId = $section->id;
        $this->sectionTitle = $section->title;
        $this->sectionDescription = $section->description;
        $this->showSectionModal = true;
    }

    public function closeSectionModal()
    {
        $this->showSectionModal = false;
    }

    public function saveSection(SectionRepository $sectionRepo)
    {
        $this->validate([
            'sectionTitle' => 'required|string|max:255',
            'sectionDescription' => 'nullable|string',
        ]);

        if ($this->editSectionId) {
            $section = CourseSection::findOrFail($this->editSectionId);
            $section->update([
                'title' => $this->sectionTitle,
                'description' => $this->sectionDescription,
            ]);
            $message = 'تم تحديث القسم بنجاح.';
        } else {
            CourseSection::create([
                'course_id' => $this->courseId,
                'title' => $this->sectionTitle,
                'description' => $this->sectionDescription,
                'sort_order' => CourseSection::where('course_id', $this->courseId)->max('sort_order') + 1,
            ]);
            $message = 'تم إضافة القسم بنجاح.';
        }

        $this->closeSectionModal();
        $this->loadSections($sectionRepo);
        $this->dispatch('draft-clear'); // Clear localStorage draft
        session()->flash('message', $message);
    }

    public function openLessonModal()
    {
        $this->resetValidation();
        if (empty($this->sections)) {
            session()->flash('message', 'الرجاء إضافة قسم أولاً.');
            return;
        }
        $this->editLessonId = null;
        $this->lessonTitle = '';
        $this->lessonDescription = '';
        $this->lessonDuration = '';
        $this->videoProvider = 'youtube';
        $this->videoUrl = '';
        $this->videoFile = null;
        $this->newAttachments = [];
        $this->existingAttachments = [];
        $this->lessonSectionId = $this->sections[0]->id ?? '';
        $this->lessonType = 'video';
        $this->showLessonModal = true;
    }

    public function editLesson($id)
    {
        $this->resetValidation();
        $lesson = Lesson::with(['video', 'attachments'])->findOrFail($id);
        $this->editLessonId = $lesson->id;
        $this->lessonTitle = $lesson->title;
        $this->lessonDescription = $lesson->description;
        $this->lessonDuration = $lesson->duration;
        $this->lessonSectionId = $lesson->section_id;
        $this->lessonType = $lesson->lesson_type;
        
        $this->videoProvider = 'youtube';
        $this->videoUrl = '';
        $this->videoFile = null;
        
        $this->newAttachments = [];
        $this->existingAttachments = $lesson->attachments;

        if ($lesson->lesson_type === 'video' && $lesson->video) {
            $this->videoProvider = $lesson->video->provider;
            $this->videoUrl = $lesson->video->provider !== 'local' ? $lesson->video->video_url : '';
        }

        $this->showLessonModal = true;
    }

    public function closeLessonModal()
    {
        $this->showLessonModal = false;
    }

    public function saveLesson(SectionRepository $sectionRepo)
    {
        $rules = [
            'lessonTitle' => 'required|string|max:255',
            'lessonSectionId' => 'required|exists:course_sections,id',
            'lessonType' => 'required|in:video,text,document,quiz',
            'lessonDuration' => 'nullable|integer|min:0',
            'newAttachments.*' => 'nullable|file|max:512000', // max 500MB per file
        ];

        if ($this->lessonType === 'video') {
            $rules['videoProvider'] = 'required|in:youtube,vimeo,local';
            if ($this->videoProvider === 'local') {
                $rules['videoFile'] = $this->editLessonId ? 'nullable|mimes:mp4,mov,ogg,qt|max:512000' : 'required|mimes:mp4,mov,ogg,qt|max:512000';
            } else {
                $rules['videoUrl'] = 'required|url';
            }
        }

        $this->validate($rules);

        if ($this->editLessonId) {
            $lesson = Lesson::findOrFail($this->editLessonId);
            $lesson->update([
                'section_id' => $this->lessonSectionId,
                'title' => $this->lessonTitle,
                'lesson_type' => $this->lessonType,
                'description' => $this->lessonDescription,
                'duration' => $this->lessonDuration ?: null,
            ]);
            $message = 'تم تحديث الدرس بنجاح.';
        } else {
            $lesson = Lesson::create([
                'course_id' => $this->courseId,
                'section_id' => $this->lessonSectionId,
                'title' => $this->lessonTitle,
                'slug' => Str::slug($this->lessonTitle) . '-' . uniqid(),
                'lesson_type' => $this->lessonType,
                'description' => $this->lessonDescription,
                'duration' => $this->lessonDuration ?: null,
                'status' => 'draft',
                'preview' => false,
                'sort_order' => Lesson::where('section_id', $this->lessonSectionId)->max('sort_order') + 1,
            ]);
            $message = 'تم إضافة الدرس بنجاح.';
        }

        if ($this->lessonType === 'video') {
            $videoData = [
                'course_id' => $this->courseId,
                'title' => $this->lessonTitle,
                'provider' => $this->videoProvider,
                'duration' => $this->lessonDuration ?: null,
            ];

            if ($this->videoProvider === 'local' && $this->videoFile) {
                $videoData['video_url'] = $this->videoFile->store('lessons/videos', 'public');
            } elseif ($this->videoProvider !== 'local') {
                $videoData['video_url'] = $this->videoUrl;
            }

            if ($this->editLessonId && $lesson->video) {
                if (!isset($videoData['video_url'])) {
                    $videoData['video_url'] = $lesson->video->video_url; // keep existing if not updated
                }
                $lesson->video()->update($videoData);
            } else {
                $lesson->video()->create($videoData);
            }
        }

        // Handle Attachments
        if (!empty($this->newAttachments)) {
            foreach ($this->newAttachments as $file) {
                if ($file) {
                    $path = $file->store('lessons/attachments', 'public');
                    Attachment::create([
                        'course_id' => $this->courseId,
                        'lesson_id' => $lesson->id,
                        'title' => $file->getClientOriginalName(),
                        'original_name' => $file->getClientOriginalName(),
                        'generated_name' => basename($path),
                        'file_path' => $path,
                        'file_size' => $file->getSize(),
                        'extension' => $file->getClientOriginalExtension(),
                        'mime_type' => $file->getMimeType(),
                        'disk' => 'public',
                        'type' => 'document',
                        'uploaded_by' => auth()->id(),
                    ]);
                }
            }
        }

        $this->closeLessonModal();
        $this->loadSections($sectionRepo);
        $this->dispatch('draft-clear'); // Clear localStorage draft
        session()->flash('message', $message);
    }

    public function previewLesson($id)
    {
        $this->previewLessonData = Lesson::with(['video', 'attachments'])->findOrFail($id);
        $this->showPreviewModal = true;
    }

    public function closePreviewModal()
    {
        $this->showPreviewModal = false;
        $this->previewLessonData = null;
    }

    public function confirmDelete($type, $id)
    {
        $this->deleteType = $type;
        $this->deleteId = $id;
        $this->showDeleteModal = true;
    }

    public function closeDeleteModal()
    {
        $this->showDeleteModal = false;
        $this->deleteType = '';
        $this->deleteId = null;
    }

    public function executeDelete(SectionRepository $sectionRepo)
    {
        if ($this->deleteType === 'section') {
            $section = CourseSection::findOrFail($this->deleteId);
            $section->delete(); // Assuming cascading deletes lessons or we handle it in booted
            session()->flash('message', 'تم حذف القسم بنجاح.');
        } elseif ($this->deleteType === 'lesson') {
            $lesson = Lesson::findOrFail($this->deleteId);
            $lesson->delete();
            session()->flash('message', 'تم حذف الدرس بنجاح.');
        }

        $this->closeDeleteModal();
        $this->loadSections($sectionRepo);
    }

    public function deleteAttachment($attachmentId)
    {
        $attachment = Attachment::findOrFail($attachmentId);
        
        // Ensure we are editing this lesson's attachments
        if ($this->editLessonId == $attachment->lesson_id) {
            \Illuminate\Support\Facades\Storage::disk($attachment->disk)->delete($attachment->file_path);
            $attachment->delete();
            $this->existingAttachments = Attachment::where('lesson_id', $this->editLessonId)->get();
            session()->flash('message', 'تم حذف المرفق بنجاح.');
        }
    }

    public function render()
    {
        return view('livewire.teacher.lessons.lesson-manager')->layout('layouts.teacher');
    }
}
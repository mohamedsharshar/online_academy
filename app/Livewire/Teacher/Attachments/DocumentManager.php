<?php

namespace App\Livewire\Teacher\Attachments;

use Livewire\Component;
use App\Services\AttachmentService;
use App\Repositories\AttachmentRepository;

class DocumentManager extends Component
{
    public $courseId;
    public $attachments = [];

    public function mount($courseId, AttachmentRepository $repo)
    {
        $this->courseId = $courseId;
        $this->attachments = $repo->getByCourse($courseId);
    }

    public function render()
    {
        return view('livewire.teacher.attachments.document-manager')->layout('layouts.app');
    }
}
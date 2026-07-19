<?php

namespace App\Livewire\Teacher\Media;

use Livewire\Component;
use App\Services\VideoService;
use App\Repositories\VideoRepository;

class VideoManager extends Component
{
    public $courseId;
    public $videos = [];

    public function mount($courseId, VideoRepository $videoRepo)
    {
        $this->courseId = $courseId;
        $this->videos = $videoRepo->getAllByCourse($courseId);
    }

    public function render()
    {
        return view('livewire.teacher.media.video-manager')->layout('layouts.app');
    }
}
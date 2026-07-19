<?php

namespace App\Livewire\Student\Progress;

use Livewire\Component;
use App\Models\Enrollment;
use App\Services\ContinueLearningService;

class ContinueLearning extends Component
{
    public $enrollment;
    public $nextLesson;

    public function mount(Enrollment $enrollment, ContinueLearningService $service)
    {
        $this->enrollment = $enrollment;
        $this->nextLesson = $service->getNextLesson($enrollment);
    }

    public function render()
    {
        return view('livewire.student.progress.continue-learning');
    }
}
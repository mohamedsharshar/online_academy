<?php

namespace App\Livewire\Student\Progress;

use Livewire\Component;

class LearningStatistics extends Component
{
    public $streak = 5;
    public $hoursStudied = 12;

    public function render()
    {
        return view('livewire.student.progress.learning-statistics');
    }
}
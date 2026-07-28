<?php

namespace App\Livewire\Student;

use App\Models\LiveSession;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class LiveSessionsList extends Component
{
    public $filter = 'all'; // all, live, upcoming, recorded

    public function remindMe($sessionId)
    {
        // Add logic to save reminder preference in DB here if needed
        $this->dispatch('notify', message: 'تم تفعيل التذكير بنجاح. سنقوم بتذكيرك قبل موعد الحصة.', type: 'success');
    }

    public function render()
    {
        // For testing we will just get all. Later we can filter by the courses/subjects the student is enrolled in.
        $query = LiveSession::with(['teacher.user', 'course', 'subject'])
            ->latest('starts_at');

        if ($this->filter === 'live') {
            $query->where('status', 'live');
        } elseif ($this->filter === 'upcoming') {
            $query->where('status', 'upcoming');
        } elseif ($this->filter === 'recorded') {
            $query->where('status', 'recorded');
        }

        $sessions = $query->get();

        return view('livewire.student.live-sessions-list', [
            'sessions' => $sessions
        ])->layout('layouts.student');
    }
}

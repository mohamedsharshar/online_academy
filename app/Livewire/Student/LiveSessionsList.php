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
        $session = LiveSession::find($sessionId);
        if ($session && $session->dynamic_status === 'upcoming') {
            \App\Models\LiveSessionReminder::firstOrCreate([
                'user_id' => Auth::id(),
                'live_session_id' => $sessionId,
            ]);
            $this->dispatch('notify', message: 'تم تفعيل التذكير بنجاح. سنقوم بتذكيرك قبل موعد الحصة.', type: 'success');
        } else {
            $this->dispatch('notify', message: 'لا يمكن تفعيل التذكير لهذه الحصة.', type: 'error');
        }
    }

    public function render()
    {
        // For testing we will just get all. Later we can filter by the courses/subjects the student is enrolled in.
        $query = LiveSession::with(['teacher.user', 'course', 'subject'])
            ->latest('starts_at');

        if ($this->filter === 'live') {
            $query->where('status', 'live')->where('starts_at', '>=', now()->subHours(3));
        } elseif ($this->filter === 'upcoming') {
            $query->where('status', 'upcoming')->where('starts_at', '>=', now()->subHours(3));
        } elseif ($this->filter === 'recorded') {
            $query->where(function($q) {
                $q->where('status', 'recorded')
                  ->orWhere('starts_at', '<', now()->subHours(3));
            });
        }

        $sessions = $query->get();

        return view('livewire.student.live-sessions-list', [
            'sessions' => $sessions
        ])->layout('layouts.student');
    }
}

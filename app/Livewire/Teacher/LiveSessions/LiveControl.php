<?php

namespace App\Livewire\Teacher\LiveSessions;

use App\Models\LiveSession;
use App\Services\DailyStreamingService;
use Livewire\Component;

class LiveControl extends Component
{
    public LiveSession $session;
    public $ownerToken;

    public function mount($id)
    {
        $teacher = \App\Models\Teacher::where('user_id', auth()->id())->first();
        $this->session = LiveSession::where('id', $id)
            ->where('teacher_id', $teacher ? $teacher->id : auth()->id())
            ->firstOrFail();

        if ($this->session->meeting_provider === 'daily' && $this->session->provider_room_id) {
            $daily = new DailyStreamingService();
            $this->ownerToken = $daily->createToken(
                $this->session->provider_room_id,
                true, // isOwner
                auth()->user()->name,
                auth()->id()
            );
        }
    }

    public function startSession()
    {
        if ($this->session->status !== 'live') {
            $this->session->update([
                'status' => 'live',
                'starts_at' => now(), // update start time to actual
            ]);
            $this->dispatch('session-started');
        }
    }

    public function endSession()
    {
        if ($this->session->status === 'live') {
            $this->session->update([
                'status' => 'ended',
                'ended_at' => now(),
            ]);
            
            // Note: Recording will be finalized by webhook, but we mark the session ended
            $this->dispatch('session-ended');
            return redirect()->route('teacher.live-sessions');
        }
    }

    public function render()
    {
        return view('livewire.teacher.live-sessions.live-control')
            ->layout('layouts.teacher');
    }
}

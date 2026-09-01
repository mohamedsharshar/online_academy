<?php

namespace App\Livewire\Admin\LiveSessions;

use App\Models\LiveSession;
use Livewire\Component;
use Livewire\WithPagination;

class SessionManager extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';

    public function cancelSession($id)
    {
        $session = LiveSession::findOrFail($id);
        
        if ($session->status === 'upcoming') {
            $session->update(['status' => 'cancelled']);
            // Optionally delete the daily room via DailyStreamingService
            if ($session->meeting_provider === 'daily' && $session->provider_room_id) {
                $daily = new \App\Services\DailyStreamingService();
                $daily->deleteRoom($session->provider_room_id);
            }
            session()->flash('message', 'تم إلغاء البث المباشر بنجاح.');
        }
    }

    public function deleteRecording($id)
    {
        $recording = \App\Models\LiveSessionRecording::findOrFail($id);
        // Optionally delete the recording via provider API
        $recording->delete();
        session()->flash('message', 'تم حذف التسجيل بنجاح.');
    }

    public function render()
    {
        $query = LiveSession::with(['teacher.user', 'course', 'recordings'])
            ->when($this->search, function ($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                  ->orWhereHas('teacher.user', function($q2) {
                      $q2->where('name', 'like', '%' . $this->search . '%');
                  });
            })
            ->when($this->statusFilter, function ($q) {
                $q->where('status', $this->statusFilter);
            })
            ->latest('starts_at');

        return view('livewire.admin.live-sessions.session-manager', [
            'sessions' => $query->paginate(15)
        ])->layout('layouts.admin');
    }
}

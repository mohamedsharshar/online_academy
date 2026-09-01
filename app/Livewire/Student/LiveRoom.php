<?php

namespace App\Livewire\Student;

use App\Models\LiveSession;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class LiveRoom extends Component
{
    public $session;
    public $participantToken;

    public function mount(LiveSession $session)
    {
        $this->session = $session;
        
        $user = Auth::user();
        
        // Ensure student is allowed to view this session (Enrolled in course)
        if ($this->session->course_id) {
            $isEnrolled = \App\Models\Enrollment::where('user_id', $user->id)
                ->where('course_id', $this->session->course_id)
                ->exists();
                
            if (!$isEnrolled) {
                abort(403, 'غير مصرح لك بمشاهدة هذا البث.');
            }
        }
        
        // If it's a daily room, generate a viewer token
        if ($this->session->meeting_provider === 'daily' && $this->session->provider_room_id) {
            $daily = new \App\Services\DailyStreamingService();
            $this->participantToken = $daily->createToken(
                $this->session->provider_room_id,
                false, // NOT owner
                $user->name,
                $user->id
            );
        }
    }

    public function render()
    {
        return view('livewire.student.live-room')->layout('layouts.player');
    }
}

<?php

namespace App\Livewire\Student;

use App\Models\LiveSession;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class LiveRecording extends Component
{
    public $session;
    public $recordingUrl;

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
                abort(403, 'غير مصرح لك بمشاهدة هذا التسجيل.');
            }
        }
        
        // Find the latest ready recording
        $recording = $this->session->recordings()->where('status', 'ready')->latest()->first();
        
        if ($recording && $recording->playback_url) {
            $this->recordingUrl = $recording->playback_url;
        } elseif ($this->session->recorded_url) {
            $this->recordingUrl = $this->session->recorded_url;
        } else {
            abort(404, 'التسجيل غير متاح حالياً.');
        }
    }

    public function render()
    {
        return view('livewire.student.live-recording')->layout('layouts.player');
    }
}

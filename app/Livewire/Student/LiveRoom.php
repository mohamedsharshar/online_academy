<?php

namespace App\Livewire\Student;

use App\Models\LiveSession;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class LiveRoom extends Component
{
    public $session;

    public function mount(LiveSession $session)
    {
        $this->session = $session;
        
        // Optional: Ensure student is allowed to view this session
        // e.g. checking enrollment in course
    }

    public function render()
    {
        return view('livewire.student.live-room')->layout('layouts.player');
    }
}

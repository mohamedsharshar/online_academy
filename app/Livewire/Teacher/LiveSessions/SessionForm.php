<?php

namespace App\Livewire\Teacher\LiveSessions;

use App\Models\Course;
use App\Models\LiveSession;
use App\Models\Subject;
use Livewire\Component;
use Livewire\WithFileUploads;

class SessionForm extends Component
{
    use WithFileUploads;

    public $session;
    public $isEdit = false;

    // Form Fields
    public $title;
    public $description;
    public $course_id;
    public $subject_id;
    public $starts_at;
    public $meeting_provider = 'daily';
    public $meeting_url;
    public $recorded_url;
    public $status = 'upcoming'; // upcoming, live, recorded, cancelled
    
    public $thumbnail;
    public $existing_thumbnail;

    public function mount($sessionId = null)
    {
        if ($sessionId instanceof LiveSession) {
            $sessionId = $sessionId->id;
        }

        if ($sessionId) {
            $this->isEdit = true;
            $teacher = \App\Models\Teacher::where('user_id', auth()->id())->first();
            $this->session = LiveSession::where('id', $sessionId)
                ->where('teacher_id', $teacher ? $teacher->id : auth()->id())
                ->firstOrFail();

            $this->title = $this->session->title;
            $this->description = $this->session->description;
            $this->course_id = $this->session->course_id;
            $this->subject_id = $this->session->subject_id;
            $this->starts_at = $this->session->starts_at ? $this->session->starts_at->format('Y-m-d\TH:i') : null;
            $this->meeting_provider = $this->session->meeting_provider;
            $this->meeting_url = $this->session->meeting_url;
            $this->recorded_url = $this->session->recorded_url;
            $this->status = $this->session->status;
            $this->existing_thumbnail = $this->session->thumbnail;
        } else {
            // Default to tomorrow 10 AM
            $this->starts_at = now()->addDay()->setTime(10, 0)->format('Y-m-d\TH:i');
        }
    }

    public function save()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'course_id' => 'nullable|exists:courses,id',
            'subject_id' => 'nullable|exists:subjects,id',
            'starts_at' => 'required|date',
            'meeting_provider' => 'required|string|in:daily,zoom,google_meet,teams,other',
            'meeting_url' => 'nullable|url',
            'thumbnail' => 'nullable|image|max:2048',
        ]);

        $teacher = \App\Models\Teacher::where('user_id', auth()->id())->first();
        
        $providerRoomId = null;
        $meetingUrl = $this->meeting_url;
        
        if ($this->meeting_provider === 'daily' && !$this->isEdit) {
            $dailyService = new \App\Services\DailyStreamingService();
            $room = $dailyService->createRoom('session_' . uniqid());
            if ($room && isset($room['url'])) {
                $meetingUrl = $room['url'];
                $providerRoomId = $room['name'];
            }
        }

        $data = [
            'teacher_id' => $teacher ? $teacher->id : auth()->id(),
            'title' => $this->title,
            'description' => $this->description,
            'course_id' => $this->course_id ?: null,
            'subject_id' => $this->subject_id ?: null,
            'starts_at' => $this->starts_at,
            'meeting_provider' => $this->meeting_provider,
            'status' => $this->status,
        ];
        
        if ($meetingUrl) {
            $data['meeting_url'] = $meetingUrl;
        }
        if ($providerRoomId) {
            $data['provider_room_id'] = $providerRoomId;
        }

        if ($this->thumbnail) {
            $data['thumbnail'] = $this->thumbnail->store('live-sessions/thumbnails', 'public');
        }

        if ($this->isEdit) {
            $this->session->update($data);
            session()->flash('message', 'تم تحديث البث المباشر بنجاح.');
        } else {
            LiveSession::create($data);
            session()->flash('message', 'تم جدولة البث المباشر بنجاح.');
        }

        $this->dispatch('form-saved'); // Clear localStorage draft

        return redirect()->route('teacher.live-sessions');
    }

    public function render()
    {
        $teacher = \App\Models\Teacher::where('user_id', auth()->id())->first();
        $teacherId = $teacher ? $teacher->id : auth()->id();
        
        return view('livewire.teacher.live-sessions.session-form', [
            'courses' => Course::where('teacher_id', $teacherId)->get(),
            'subjects' => Subject::all(),
        ])->layout('layouts.teacher');
    }
}

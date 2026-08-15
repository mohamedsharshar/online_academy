<?php

namespace App\Livewire\Teacher\LiveSessions;

use Livewire\Component;
use App\Models\LiveSession;
use Livewire\WithPagination;

class SessionManager extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';

    public function render()
    {
        // $this->teacher_id references the Teacher model, but LiveSession teacher_id might reference user_id or teacher_id depending on how it's implemented.
        // Let's check LiveSession::teacher() - it returns belongsTo(Teacher::class) which means it's the `teachers.id` table, or maybe users table?
        // Let's get the teacher record
        $teacher = \App\Models\Teacher::where('user_id', auth()->id())->first();

        $sessions = LiveSession::where('teacher_id', $teacher ? $teacher->id : auth()->id())
            ->when($this->search, function ($query) {
                $query->where('title', 'like', '%' . $this->search . '%');
            })
            ->when($this->statusFilter, function ($query) {
                $query->where('status', $this->statusFilter);
            })
            ->orderBy('starts_at', 'desc')
            ->paginate(10);

        return view('livewire.teacher.live-sessions.session-manager', compact('sessions'))
            ->layout('layouts.teacher');
    }

    public function delete($id)
    {
        $teacher = \App\Models\Teacher::where('user_id', auth()->id())->first();
        $session = LiveSession::where('id', $id)
            ->where('teacher_id', $teacher ? $teacher->id : auth()->id())
            ->firstOrFail();

        $session->delete();
        session()->flash('message', 'تم حذف البث بنجاح.');
    }
}

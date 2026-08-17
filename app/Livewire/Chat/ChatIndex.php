<?php

namespace App\Livewire\Chat;

use App\Models\Conversation;
use Livewire\Component;
use Livewire\Attributes\On;

class ChatIndex extends Component
{
    public $activeConversationId = null;

    public function mount()
    {
        $teacherUserId = request('teacher_id');
        $courseId = request('course_id');
        
        if ($teacherUserId) {
            $user = auth()->user();
            if ($user->hasRole('student')) {
                $teacher = \App\Models\Teacher::where('user_id', $teacherUserId)->first();
                if ($teacher && $user->student) {
                    $conversation = Conversation::firstOrCreate([
                        'student_id' => $user->student->id,
                        'teacher_id' => $teacher->id,
                        'course_id' => $courseId,
                    ]);
                    $this->activeConversationId = $conversation->id;
                }
            }
        }
    }

    #[On('conversation-selected')]
    public function setActiveConversation($id)
    {
        $this->activeConversationId = $id;
    }

    public function render()
    {
        $activeConversation = $this->activeConversationId ? Conversation::find($this->activeConversationId) : null;
        
        $layout = 'layouts.app';
        if (auth()->user()) {
            if (auth()->user()->hasRole('admin')) {
                $layout = 'layouts.admin';
            } elseif (auth()->user()->hasRole('teacher')) {
                $layout = 'layouts.teacher';
            } elseif (auth()->user()->hasRole('student')) {
                $layout = 'layouts.student';
            }
        }
        
        return view('livewire.chat.chat-index', [
            'activeConversation' => $activeConversation
        ])->layout($layout);
    }
}

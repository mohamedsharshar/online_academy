<?php

namespace App\Livewire\Chat;

use App\Models\Conversation;
use App\Models\Course;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ChatList extends Component
{
    public $conversations = [];
    public $enrolledCourses = [];
    public $activeConversationId = null;
    public $search = '';

    public function mount()
    {
        $this->loadConversations();
    }

    public function getFilteredConversationsProperty()
    {
        if (empty($this->search)) {
            return $this->conversations;
        }

        $term = strtolower($this->search);

        return collect($this->conversations)->filter(function ($conv) use ($term) {
            $user = Auth::user();
            $otherUser = $user->hasRole('teacher') ? $conv->student->user : $conv->teacher->user;
            $name = strtolower($otherUser->name ?? '');
            $course = strtolower($conv->course->title ?? '');
            
            return str_contains($name, $term) || str_contains($course, $term);
        });
    }

    public function getFilteredCoursesProperty()
    {
        if (empty($this->search)) {
            return $this->enrolledCourses;
        }

        $term = strtolower($this->search);

        return collect($this->enrolledCourses)->filter(function ($course) use ($term) {
            $name = strtolower($course->title ?? '');
            return str_contains($name, $term);
        });
    }

    public function loadConversations()
    {
        $user = Auth::user();
        if (!$user) return;

        if ($user->hasRole('teacher')) {
            if (!$user->teacher) return;
            $this->conversations = Conversation::where('teacher_id', $user->teacher->id)
                ->whereNotNull('course_id')
                ->with(['student.user', 'course'])
                ->orderByDesc('last_message_at')
                ->get();
        } elseif ($user->hasRole('student')) {
            if (!$user->student) return;
            $this->conversations = Conversation::where('student_id', $user->student->id)
                ->whereNotNull('course_id')
                ->with(['teacher.user', 'course'])
                ->orderByDesc('last_message_at')
                ->get();
            
            // Get available courses for student to start a chat with the teacher
            $this->enrolledCourses = \App\Models\Course::whereHas('enrollments', function ($query) use ($user) {
                $query->where('student_id', $user->student->id);
            })->with('teacher')->get();
        }
    }

    public function selectConversation($id)
    {
        $this->activeConversationId = $id;
        $this->dispatch('conversation-selected', id: $id);
    }

    public function startNewConversation($teacherUserId, $courseId = null)
    {
        $user = Auth::user();
        if (!$user->hasRole('student') || !$user->student) return;

        $teacher = \App\Models\Teacher::firstOrCreate(['user_id' => $teacherUserId]);

        $conversation = Conversation::firstOrCreate([
            'student_id' => $user->student->id,
            'teacher_id' => $teacher->id,
            'course_id' => $courseId,
        ]);

        $this->loadConversations();
        $this->selectConversation($conversation->id);
    }

    public function render()
    {
        return view('livewire.chat.chat-list');
    }
}

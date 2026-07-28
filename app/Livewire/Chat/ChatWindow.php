<?php

namespace App\Livewire\Chat;

use App\Events\MessageSent;
use App\Models\Conversation;
use App\Models\ConversationMessage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\On;

class ChatWindow extends Component
{
    use WithFileUploads;

    public $conversation;
    public $messages = [];
    public $body = '';
    public $attachment;
    public $audio;

    public function mount(Conversation $conversation)
    {
        $this->conversation = $conversation;
        $this->loadMessages();
    }

    public function loadMessages()
    {
        $this->messages = $this->conversation->messages()->oldest()->get();
    }

    // Reverb listening event
    #[On('echo-private:conversation.{conversation.id},MessageSent')]
    public function receiveMessage($event)
    {
        // When a new message is received via broadcast, reload messages
        $this->loadMessages();
        // Optional: emit to browser to scroll down
        $this->dispatch('message-received');
    }

    public function sendMessage()
    {
        $user = Auth::user();
        if (!$user) return;

        // Determine sender type based on user role/guard
        $senderType = $user->hasRole('student') ? 'student' : 'teacher';

        $type = 'text';
        $path = null;

        if ($this->audio && $this->audio->isValid() && $this->audio->getSize() > 0) {
            $type = 'audio';
            $path = $this->audio->store('chat_attachments', 'public');
            $this->body = 'Voice message';
        } elseif ($this->attachment && $this->attachment->isValid() && $this->attachment->getSize() > 0) {
            $extension = $this->attachment->extension();
            if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                $type = 'image';
            } else {
                $type = 'file';
            }
            $path = $this->attachment->store('chat_attachments', 'public');
            $this->body = $this->attachment->getClientOriginalName();
        } elseif (trim($this->body) === '') {
            return;
        }

        $message = $this->conversation->messages()->create([
            'sender_id' => $user->id,
            'sender_type' => $senderType,
            'body' => $this->body,
            'type' => $type,
            'attachment_path' => $path,
        ]);

        $this->conversation->update(['last_message_at' => now()]);

        // Broadcast event
        try {
            broadcast(new MessageSent($message))->toOthers();
        } catch (\Exception $e) {
            // Ignore broadcasting errors if Reverb is offline or socket ID is undefined
        }

        $this->reset(['body', 'attachment', 'audio']);
        $this->loadMessages();
        $this->dispatch('message-sent');
    }

    public function deleteMessage($messageId)
    {
        $message = ConversationMessage::find($messageId);
        if (!$message || $message->conversation_id !== $this->conversation->id) return;
        
        $user = Auth::user();
        $senderType = $user->hasRole('student') ? 'student' : 'teacher';
        
        if ($message->sender_id === $user->id && $message->sender_type === $senderType) {
            if ($message->attachment_path) {
                Storage::disk('public')->delete($message->attachment_path);
            }
            $message->delete();
            $this->loadMessages();
        }
    }

    public function render()
    {
        return view('livewire.chat.chat-window');
    }
}

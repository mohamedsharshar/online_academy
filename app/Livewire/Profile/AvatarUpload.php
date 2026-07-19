<?php

namespace App\Livewire\Profile;

use App\Services\User\AvatarService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;

class AvatarUpload extends Component
{
    use WithFileUploads;

    public $photo;

    public function save(AvatarService $avatarService)
    {
        $this->validate([
            'photo' => 'image|max:2048', // 2MB Max
        ]);

        $avatarService->uploadAvatar(Auth::user(), $this->photo);

        $this->reset('photo');
        session()->flash('message', 'Avatar updated.');
    }

    public function render()
    {
        return view('livewire.profile.avatar-upload');
    }
}
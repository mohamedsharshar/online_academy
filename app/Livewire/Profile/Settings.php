<?php

namespace App\Livewire\Profile;

use App\Services\User\ProfileService;
use App\Services\Auth\PasswordService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Settings extends Component
{
    public string $name = '';
    public ?string $phone = '';
    public ?string $bio = '';
    public string $timezone = 'UTC';
    public string $language = 'en';

    public string $current_password = '';
    public string $password = '';
    public string $password_confirmation = '';

    public function mount()
    {
        $user = Auth::user();
        $this->name = $user->name;
        $this->phone = $user->phone;
        $this->bio = $user->bio;
        $this->timezone = $user->timezone ?? 'UTC';
        $this->language = $user->language ?? 'en';
    }

    public function updateProfile(ProfileService $profileService)
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string',
            'bio' => 'nullable|string',
            'timezone' => 'required|string',
            'language' => 'required|string',
        ]);

        $profileService->updateProfile(Auth::user(), [
            'name' => $this->name,
            'phone' => $this->phone,
            'bio' => $this->bio,
            'timezone' => $this->timezone,
            'language' => $this->language,
        ]);

        session()->flash('profile_message', 'Profile updated successfully.');
    }

    public function updatePassword(PasswordService $passwordService)
    {
        $this->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|min:8|confirmed',
        ]);

        $passwordService->changePassword(Auth::user(), $this->password);

        $this->reset(['current_password', 'password', 'password_confirmation']);
        session()->flash('password_message', 'Password updated successfully.');
    }

    public function render()
    {
        return view('livewire.profile.settings')->layout('layouts.app');
    }
}
<?php

namespace App\Livewire\Profile;

use App\Services\User\ProfileService;
use App\Services\Auth\PasswordService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Settings extends Component
{
    public string $name = '';
    public string $email = '';
    public ?string $phone = '';
    public ?string $bio = '';
    public string $timezone = 'UTC';
    public string $language = 'en';
    public ?string $governorate = '';
    public ?string $gender = '';
    public ?string $birth_date = '';

    public string $current_password = '';
    public string $password = '';
    public string $password_confirmation = '';

    public function mount()
    {
        $user = Auth::user();
        $this->name = $user->name;
        $this->email = $user->email;
        $this->phone = $user->phone;
        $this->bio = $user->bio;
        $this->timezone = $user->timezone ?? 'UTC';
        $this->language = $user->language ?? 'ar';
        $this->governorate = $user->governorate;
        $this->gender = $user->gender;
        $this->birth_date = $user->birth_date;
    }

    public function updateProfile(ProfileService $profileService)
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'phone' => ['nullable', 'string', 'regex:/^01[0125][0-9]{8}$/', 'unique:users,phone,' . Auth::id()],
            'bio' => 'nullable|string',
            'timezone' => 'required|string',
            'language' => 'required|string',
            'governorate' => 'nullable|string|max:255',
            'gender' => 'nullable|in:male,female',
            'birth_date' => 'nullable|date',
        ]);

        $profileService->updateProfile(Auth::user(), [
            'name' => $this->name,
            'phone' => $this->phone ?: null,
            'bio' => $this->bio ?: null,
            'timezone' => $this->timezone,
            'language' => $this->language,
            'governorate' => $this->governorate ?: null,
            'gender' => $this->gender ?: null,
            'birth_date' => $this->birth_date ?: null,
        ]);

        session()->flash('profile_message', 'Profile updated successfully.');
        $this->dispatch('form-saved'); // Clear localStorage draft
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
        $layout = 'layouts.app';
        if (Auth::user()) {
            if (Auth::user()->hasRole('admin')) {
                $layout = 'layouts.admin';
            } elseif (Auth::user()->hasRole('teacher')) {
                $layout = 'layouts.teacher';
            } elseif (Auth::user()->hasRole('student')) {
                $layout = 'layouts.student';
            }
        }
        return view('livewire.profile.settings')->layout($layout);
    }
}
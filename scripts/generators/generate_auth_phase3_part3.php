<?php

$basePath = __DIR__ . '/../../';

file_put_contents($basePath . 'app/Livewire/Auth/ResetPassword.php', <<<'PHP'
<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ResetPassword extends Component
{
    public string $token = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    protected array $rules = [
        'token' => 'required',
        'email' => 'required|email',
        'password' => 'required|min:8|confirmed',
    ];

    public function mount(string $token)
    {
        $this->token = $token;
        $this->email = request()->query('email', '');
    }

    public function resetPassword()
    {
        $this->validate();

        $status = Password::broker()->reset(
            [
                'email' => $this->email,
                'password' => $this->password,
                'password_confirmation' => $this->password_confirmation,
                'token' => $this->token,
            ],
            function ($user, $password) {
                $user->password = Hash::make($password);
                $user->setRememberToken(Str::random(60));
                $user->save();

                event(new \Illuminate\Auth\Events\PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('status', __($status));
        }

        $this->addError('email', __($status));
    }

    public function render()
    {
        return view('livewire.auth.reset-password')->layout('layouts.auth');
    }
}
PHP);

file_put_contents($basePath . 'resources/views/livewire/auth/reset-password.blade.php', <<<'BLADE'
<div>
    <h2 class="text-2xl font-bold text-center mb-6">Reset Password</h2>
    
    <form wire:submit.prevent="resetPassword" class="space-y-4">
        <input type="hidden" wire:model="token">

        <div>
            <x-ui.label for="email" value="Email" />
            <x-ui.input wire:model.defer="email" id="email" type="email" class="w-full mt-1" required autofocus readonly />
            <x-ui.input-error for="email" class="mt-2" />
        </div>

        <div>
            <x-ui.label for="password" value="New Password" />
            <x-ui.input wire:model.defer="password" id="password" type="password" class="w-full mt-1" required />
            <x-ui.input-error for="password" class="mt-2" />
        </div>

        <div>
            <x-ui.label for="password_confirmation" value="Confirm New Password" />
            <x-ui.input wire:model.defer="password_confirmation" id="password_confirmation" type="password" class="w-full mt-1" required />
        </div>

        <x-ui.button type="submit" class="w-full justify-center">
            <span wire:loading.remove wire:target="resetPassword">Reset Password</span>
            <span wire:loading wire:target="resetPassword">Resetting...</span>
        </x-ui.button>
    </form>
</div>
BLADE);

// Profile Settings
file_put_contents($basePath . 'app/Livewire/Profile/Settings.php', <<<'PHP'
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
PHP);

file_put_contents($basePath . 'resources/views/livewire/profile/settings.blade.php', <<<'BLADE'
<div class="max-w-4xl mx-auto py-10 sm:px-6 lg:px-8 space-y-10">
    <x-ui.card>
        <x-slot name="header">
            <h3 class="text-lg font-medium leading-6 text-slate-900 dark:text-slate-100">Profile Information</h3>
        </x-slot>
        <form wire:submit.prevent="updateProfile" class="space-y-4">
            @if (session()->has('profile_message'))
                <div class="text-emerald-600 text-sm mb-4">{{ session('profile_message') }}</div>
            @endif
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <x-ui.label for="name" value="Name" />
                    <x-ui.input wire:model.defer="name" id="name" type="text" class="w-full mt-1" />
                    <x-ui.input-error for="name" class="mt-2" />
                </div>
                <div>
                    <x-ui.label for="phone" value="Phone" />
                    <x-ui.input wire:model.defer="phone" id="phone" type="text" class="w-full mt-1" />
                    <x-ui.input-error for="phone" class="mt-2" />
                </div>
                <div>
                    <x-ui.label for="timezone" value="Timezone" />
                    <select wire:model.defer="timezone" class="mt-1 block w-full border-slate-300 dark:border-slate-700 dark:bg-slate-900 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="UTC">UTC</option>
                        <option value="America/New_York">Eastern Time</option>
                        <option value="Europe/London">London</option>
                    </select>
                </div>
                <div>
                    <x-ui.label for="language" value="Language" />
                    <select wire:model.defer="language" class="mt-1 block w-full border-slate-300 dark:border-slate-700 dark:bg-slate-900 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="en">English</option>
                        <option value="ar">Arabic</option>
                    </select>
                </div>
            </div>
            
            <div>
                <x-ui.label for="bio" value="Bio" />
                <textarea wire:model.defer="bio" id="bio" class="mt-1 block w-full border-slate-300 dark:border-slate-700 dark:bg-slate-900 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" rows="3"></textarea>
            </div>

            <x-ui.button type="submit">Save Profile</x-ui.button>
        </form>
    </x-ui.card>

    <x-ui.card>
        <x-slot name="header">
            <h3 class="text-lg font-medium leading-6 text-slate-900 dark:text-slate-100">Update Password</h3>
        </x-slot>
        <form wire:submit.prevent="updatePassword" class="space-y-4">
            @if (session()->has('password_message'))
                <div class="text-emerald-600 text-sm mb-4">{{ session('password_message') }}</div>
            @endif
            
            <div>
                <x-ui.label for="current_password" value="Current Password" />
                <x-ui.input wire:model.defer="current_password" id="current_password" type="password" class="w-full mt-1" />
                <x-ui.input-error for="current_password" class="mt-2" />
            </div>

            <div>
                <x-ui.label for="new_password" value="New Password" />
                <x-ui.input wire:model.defer="password" id="new_password" type="password" class="w-full mt-1" />
                <x-ui.input-error for="password" class="mt-2" />
            </div>

            <div>
                <x-ui.label for="password_confirmation" value="Confirm Password" />
                <x-ui.input wire:model.defer="password_confirmation" id="password_confirmation" type="password" class="w-full mt-1" />
            </div>

            <x-ui.button type="submit">Change Password</x-ui.button>
        </form>
    </x-ui.card>
</div>
BLADE);

// Profile Avatar
file_put_contents($basePath . 'app/Livewire/Profile/AvatarUpload.php', <<<'PHP'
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
PHP);

file_put_contents($basePath . 'resources/views/livewire/profile/avatar-upload.blade.php', <<<'BLADE'
<div>
    <form wire:submit.prevent="save">
        @if ($photo)
            Photo Preview:
            <img src="{{ $photo->temporaryUrl() }}" class="w-20 h-20 rounded-full mb-4 object-cover">
        @elseif(auth()->user()->avatar)
            <img src="{{ asset(auth()->user()->avatar) }}" class="w-20 h-20 rounded-full mb-4 object-cover">
        @endif

        <input type="file" wire:model="photo">
        <x-ui.input-error for="photo" class="mt-2" />

        <x-ui.button type="submit" class="mt-4">Upload Avatar</x-ui.button>
    </form>
</div>
BLADE);

echo "Remaining Livewire Components and Views Generated.\n";

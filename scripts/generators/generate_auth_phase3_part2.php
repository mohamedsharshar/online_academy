<?php

$basePath = __DIR__ . '/../../';

// 1. Livewire Classes
file_put_contents($basePath . 'app/Livewire/Auth/Login.php', <<<'PHP'
<?php

namespace App\Livewire\Auth;

use App\Services\Auth\AuthService;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class Login extends Component
{
    public string $email = '';
    public string $password = '';
    public bool $remember = false;

    protected array $rules = [
        'email' => 'required|email',
        'password' => 'required',
    ];

    public function login(AuthService $authService)
    {
        $this->validate();

        if ($authService->login(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            return redirect()->intended(route('dashboard'));
        }

        throw ValidationException::withMessages([
            'email' => __('auth.failed'),
        ]);
    }

    public function render()
    {
        return view('livewire.auth.login')->layout('layouts.auth');
    }
}
PHP);

file_put_contents($basePath . 'app/Livewire/Auth/Register.php', <<<'PHP'
<?php

namespace App\Livewire\Auth;

use App\Services\Auth\AuthService;
use Livewire\Component;

class Register extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public bool $terms = false;

    protected array $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:8|confirmed',
        'terms' => 'accepted',
    ];

    public function register(AuthService $authService)
    {
        $this->validate();

        $user = $authService->register([
            'name' => $this->name,
            'email' => $this->email,
            'password' => $this->password,
        ]);

        auth()->login($user);

        return redirect()->route('dashboard');
    }

    public function render()
    {
        return view('livewire.auth.register')->layout('layouts.auth');
    }
}
PHP);

file_put_contents($basePath . 'app/Livewire/Auth/ForgotPassword.php', <<<'PHP'
<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Password;

class ForgotPassword extends Component
{
    public string $email = '';
    public ?string $status = null;

    protected array $rules = [
        'email' => 'required|email',
    ];

    public function sendResetLink()
    {
        $this->validate();

        $status = Password::broker()->sendResetLink(['email' => $this->email]);

        if ($status === Password::RESET_LINK_SENT) {
            $this->status = __($status);
        } else {
            $this->addError('email', __($status));
        }
    }

    public function render()
    {
        return view('livewire.auth.forgot-password')->layout('layouts.auth');
    }
}
PHP);

// 2. Auth Layout
if (!is_dir($basePath . 'resources/views/layouts')) mkdir($basePath . 'resources/views/layouts', 0755, true);

file_put_contents($basePath . 'resources/views/layouts/auth.blade.php', <<<'BLADE'
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Educational Platform') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="font-sans antialiased bg-slate-50 dark:bg-slate-900 text-slate-900 dark:text-slate-100 flex items-center justify-center min-h-screen">
    <div class="w-full max-w-md p-8 bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-700">
        <div class="flex justify-center mb-8">
            <x-ui.logo class="h-10 w-auto text-indigo-600 dark:text-indigo-400" />
        </div>
        {{ $slot }}
    </div>
    @livewireScripts
</body>
</html>
BLADE);

// 3. Auth Views
file_put_contents($basePath . 'resources/views/livewire/auth/login.blade.php', <<<'BLADE'
<div>
    <h2 class="text-2xl font-bold text-center mb-6">Welcome Back</h2>
    
    <form wire:submit.prevent="login" class="space-y-4">
        <div>
            <x-ui.label for="email" value="Email" />
            <x-ui.input wire:model.defer="email" id="email" type="email" class="w-full mt-1" required autofocus />
            <x-ui.input-error for="email" class="mt-2" />
        </div>

        <div>
            <div class="flex justify-between items-center mt-1">
                <x-ui.label for="password" value="Password" />
                <a href="{{ route('password.request') }}" class="text-sm text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">Forgot password?</a>
            </div>
            <x-ui.input wire:model.defer="password" id="password" type="password" class="w-full mt-1" required />
            <x-ui.input-error for="password" class="mt-2" />
        </div>

        <div class="flex items-center">
            <input wire:model.defer="remember" id="remember" type="checkbox" class="rounded border-slate-300 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:bg-slate-900 dark:border-slate-700">
            <label for="remember" class="ml-2 text-sm text-slate-600 dark:text-slate-400">Remember me</label>
        </div>

        <x-ui.button type="submit" class="w-full justify-center">
            <span wire:loading.remove wire:target="login">Sign In</span>
            <span wire:loading wire:target="login">Signing in...</span>
        </x-ui.button>
    </form>
    
    <p class="mt-6 text-center text-sm text-slate-600 dark:text-slate-400">
        Don't have an account? <a href="{{ route('register') }}" class="font-medium text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">Sign up</a>
    </p>
</div>
BLADE);

file_put_contents($basePath . 'resources/views/livewire/auth/register.blade.php', <<<'BLADE'
<div>
    <h2 class="text-2xl font-bold text-center mb-6">Create an Account</h2>
    
    <form wire:submit.prevent="register" class="space-y-4">
        <div>
            <x-ui.label for="name" value="Full Name" />
            <x-ui.input wire:model.defer="name" id="name" type="text" class="w-full mt-1" required autofocus />
            <x-ui.input-error for="name" class="mt-2" />
        </div>

        <div>
            <x-ui.label for="email" value="Email" />
            <x-ui.input wire:model.defer="email" id="email" type="email" class="w-full mt-1" required />
            <x-ui.input-error for="email" class="mt-2" />
        </div>

        <div>
            <x-ui.label for="password" value="Password" />
            <x-ui.input wire:model.defer="password" id="password" type="password" class="w-full mt-1" required />
            <x-ui.input-error for="password" class="mt-2" />
        </div>

        <div>
            <x-ui.label for="password_confirmation" value="Confirm Password" />
            <x-ui.input wire:model.defer="password_confirmation" id="password_confirmation" type="password" class="w-full mt-1" required />
        </div>

        <div class="flex items-center">
            <input wire:model.defer="terms" id="terms" type="checkbox" class="rounded border-slate-300 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:bg-slate-900 dark:border-slate-700" required>
            <label for="terms" class="ml-2 text-sm text-slate-600 dark:text-slate-400">I agree to the Terms and Privacy Policy</label>
        </div>

        <x-ui.button type="submit" class="w-full justify-center">
            <span wire:loading.remove wire:target="register">Sign Up</span>
            <span wire:loading wire:target="register">Creating Account...</span>
        </x-ui.button>
    </form>
    
    <p class="mt-6 text-center text-sm text-slate-600 dark:text-slate-400">
        Already have an account? <a href="{{ route('login') }}" class="font-medium text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">Sign in</a>
    </p>
</div>
BLADE);

file_put_contents($basePath . 'resources/views/livewire/auth/forgot-password.blade.php', <<<'BLADE'
<div>
    <h2 class="text-2xl font-bold text-center mb-6">Reset Password</h2>
    
    @if ($status)
        <div class="mb-4 font-medium text-sm text-emerald-600 dark:text-emerald-400">
            {{ $status }}
        </div>
    @endif

    <form wire:submit.prevent="sendResetLink" class="space-y-4">
        <div>
            <x-ui.label for="email" value="Email" />
            <x-ui.input wire:model.defer="email" id="email" type="email" class="w-full mt-1" required autofocus />
            <x-ui.input-error for="email" class="mt-2" />
        </div>

        <x-ui.button type="submit" class="w-full justify-center">
            <span wire:loading.remove wire:target="sendResetLink">Email Password Reset Link</span>
            <span wire:loading wire:target="sendResetLink">Sending...</span>
        </x-ui.button>
    </form>
</div>
BLADE);

echo "Livewire Components and Views Generated.\n";

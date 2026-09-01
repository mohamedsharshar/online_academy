<?php

namespace App\Livewire\Auth;

use App\Services\Auth\AuthService;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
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

    public function messages()
    {
        return [
            'email.required' => 'نسيت تكتب البريد الإلكتروني',
            'email.email' => 'لازم البريد الإلكتروني يبقا صحيح',
            'password.required' => 'لازم تكتب كلمة سر',
        ];
    }

    public function login(AuthService $authService)
    {
        $this->validate();

        $this->ensureIsNotRateLimited();

        if ($authService->login(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            RateLimiter::clear($this->throttleKey());
            return redirect()->intended(route('home'));
        }

        RateLimiter::hit($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => 'بيانات تسجيل الدخول غير صحيحة.',
        ]);
    }

    protected function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => 'محاولات تسجيل دخول كثيرة جداً. يرجى المحاولة بعد ' . ceil($seconds / 60) . ' دقيقة.',
        ]);
    }

    protected function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->email).'|'.request()->ip());
    }

    public function render()
    {
        return view('livewire.auth.login')->layout('layouts.auth');
    }
}
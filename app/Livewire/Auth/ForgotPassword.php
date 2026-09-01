<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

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

        $this->ensureIsNotRateLimited();

        // We ignore the status to prevent user enumeration
        Password::broker()->sendResetLink(['email' => $this->email]);

        // Always show success message
        $this->status = 'تم إرسال رابط استعادة كلمة المرور إذا كان البريد الإلكتروني مسجلاً لدينا.';
        
        RateLimiter::hit($this->throttleKey());
    }

    protected function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 3)) {
            return;
        }

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => 'محاولات استعادة كثيرة جداً. يرجى المحاولة بعد ' . ceil($seconds / 60) . ' دقيقة.',
        ]);
    }

    protected function throttleKey(): string
    {
        return 'forgot-password|'.request()->ip();
    }

    public function render()
    {
        return view('livewire.auth.forgot-password')->layout('layouts.auth');
    }
}
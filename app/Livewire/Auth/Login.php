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

        if ($authService->login(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            return redirect()->intended(route('home'));
        }

        throw ValidationException::withMessages([
            'email' => 'البريد الإلكتروني أو كلمة السر غلط',
        ]);
    }

    public function render()
    {
        return view('livewire.auth.login')->layout('layouts.auth');
    }
}
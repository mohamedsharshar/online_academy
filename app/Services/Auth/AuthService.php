<?php

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Str;

class AuthService
{
    public function register(array $data): User
    {
        $data['password'] = Hash::make($data['password']);
        $data['uuid'] = (string) Str::uuid();
        
        $user = User::create($data);
        
        // Assign default role based on some logic, typically 'student'
        $user->assignRole('student');

        event(new Registered($user));

        return $user;
    }

    public function login(array $credentials, bool $remember = false): bool
    {
        if (Auth::attempt($credentials, $remember)) {
            $this->updateLoginTracking(Auth::user());
            return true;
        }

        return false;
    }

    public function logout(): void
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
    }

    protected function updateLoginTracking(User $user): void
    {
        $user->update([
            'last_login_at' => now(),
            'login_ip' => request()->ip(),
        ]);
    }
}
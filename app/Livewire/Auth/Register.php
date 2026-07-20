<?php

namespace App\Livewire\Auth;

use App\Models\Grade;
use App\Services\Auth\AuthService;
use Livewire\Component;

class Register extends Component
{
    public string $first_name = '';
    public string $last_name = '';
    public string $email = '';
    public string $phone = '';
    public string $parent_phone = '';
    public string $governorate = '';
    public string $grade_id = '';
    public string $stream = '';
    public string $password = '';
    public string $password_confirmation = '';
    public bool $terms = false;

    public function rules()
    {
        return [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:users',
            'parent_phone' => 'required|string|max:20',
            'governorate' => 'required|string|max:100',
            'grade_id' => 'required|exists:grades,id',
            'stream' => 'required|string|in:علمي علوم,علمي رياضه,ادبي,بكالوريا',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
        ];
    }

    public function register(AuthService $authService)
    {
        $this->validate();

        $user = $authService->register([
            'name' => $this->first_name . ' ' . $this->last_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'parent_phone' => $this->parent_phone,
            'governorate' => $this->governorate,
            'grade_id' => $this->grade_id,
            'stream' => $this->stream,
            'password' => $this->password,
        ]);

        auth()->login($user);

        return redirect()->route('dashboard');
    }

    public function render()
    {
        $grades = Grade::where('status', 'active')->get();
        return view('livewire.auth.register', compact('grades'))->layout('layouts.auth');
    }
}
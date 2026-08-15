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
            'parent_phone' => 'required|string|max:20|different:phone',
            'governorate' => 'required|string|max:100',
            'grade_id' => 'required|exists:grades,id',
            'stream' => 'required|string|in:علمي علوم,علمي رياضه,ادبي,بكالوريا',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
        ];
    }

    public function messages()
    {
        return [
            'first_name.required' => 'لازم تكتب اسمك الأول',
            'last_name.required' => 'لازم تكتب اسمك الأخير',
            'phone.required' => 'نسيت تكتب رقم تليفونك',
            'phone.unique' => 'رقم الهاتف مسجل بالفعل علي الموقع',
            'parent_phone.required' => 'لازم تكتب رقم تليفون ولي الأمر',
            'parent_phone.different' => 'مينفعش رقم ولي الأمر يكون نفس رقمك، اكتب رقم مختلف',
            'governorate.required' => 'اختار محافظتك',
            'grade_id.required' => 'اختار الصف الدراسي بتاعك',
            'stream.required' => 'اختار الشعبة بتاعتك',
            'email.required' => 'نسيت تكتب البريد الإلكتروني',
            'email.email' => 'لازم البريد الإلكتروني يبقا صحيح',
            'email.unique' => 'البريد الإلكتروني دا متسجل بيه قبل كدا',
            'password.required' => 'لازم تكتب كلمة سر',
            'password.min' => 'كلمة السر لازم تبقا 8 حروف على الأقل',
            'password.confirmed' => 'كلمة السر وتأكيد كلمة السر مش متطابقين',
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

        $this->dispatch('form-saved'); // Clear localStorage draft after successful registration

        return redirect()->route('home');
    }

    public function render()
    {
        $grades = Grade::where('status', 'active')->get();
        return view('livewire.auth.register', compact('grades'))->layout('layouts.auth');
    }
}
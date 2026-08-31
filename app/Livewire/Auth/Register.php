<?php

namespace App\Livewire\Auth;

use App\Models\Grade;
use App\Services\Auth\AuthService;
use Livewire\Component;

use Livewire\Attributes\Computed;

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

    public function updatedGradeId($value)
    {
        $this->stream = '';
    }

    #[Computed]
    public function availableStreams()
    {
        if (!$this->grade_id) {
            return [];
        }
        $grade = Grade::find($this->grade_id);
        if (!$grade) {
            return [];
        }
        $name = $grade->name;
        if (str_contains($name, 'الأول الثانوي')) {
            return ['عام' => 'عام'];
        } elseif (str_contains($name, 'الثاني الثانوي') || str_contains($name, 'الثالث الثانوي')) {
            return [
                'علمي علوم' => 'علمي علوم',
                'علمي رياضه' => 'علمي رياضه',
                'ادبي' => 'أدبي',
                'بكالوريا' => 'بكالوريا'
            ];
        }
        return [];
    }

    public function rules()
    {
        $streamRules = ['nullable'];
        $streams = $this->availableStreams;
        if (!empty($streams)) {
            $streamRules = ['required', 'string', \Illuminate\Validation\Rule::in(array_keys($streams))];
        }

        return [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone' => ['required', 'string', 'regex:/^01[0125][0-9]{8}$/', 'unique:users'],
            'parent_phone' => ['required', 'string', 'regex:/^\+?[0-9]{7,15}$/', 'different:phone'],
            'governorate' => 'required|string|max:100',
            'grade_id' => 'required|exists:grades,id',
            'stream' => $streamRules,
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
            'phone.regex' => 'رقم الهاتف يجب أن يكون رقم مصري صحيح (11 رقم يبدأ بـ 01)',
            'parent_phone.required' => 'لازم تكتب رقم تليفون ولي الأمر',
            'parent_phone.different' => 'مينفعش رقم ولي الأمر يكون نفس رقمك، اكتب رقم مختلف',
            'parent_phone.regex' => 'رقم ولي الأمر غير صحيح',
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
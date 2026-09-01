<?php

namespace App\Livewire\Auth;

use App\Models\Grade;
use App\Services\Auth\AuthService;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Register extends Component
{
    /*
    |--------------------------------------------------------------------------
    | Grade → Track Mapping (Configurable)
    |--------------------------------------------------------------------------
    |
    | This single data structure controls which grades display the Track
    | (الشعبة) dropdown. Grades whose names contain any of these keys will
    | show the corresponding track options. All other grades will see the
    | Track field disabled with a "لا يوجد شعب لهذا الصف" message.
    |
    | To add/remove tracks for a grade, simply edit this array.
    | Keys are matched via str_contains() against the grade name from the DB.
    |
    */
    private const GRADE_TRACK_MAP = [
        'الثاني الثانوي' => [
            'علمي علوم' => 'علمي علوم',
            'علمي رياضه' => 'علمي رياضة',
            'ادبي' => 'أدبي',
            'بكالوريا' => 'بكالوريا',
        ],
        'الثالث الثانوي' => [
            'علمي علوم' => 'علمي علوم',
            'علمي رياضه' => 'علمي رياضة',
            'ادبي' => 'أدبي',
            'بكالوريا' => 'بكالوريا',
        ],
    ];

    // ── Form Properties ─────────────────────────────────────────────────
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

    // ── Lifecycle Hooks: Real-time Validation on Blur ────────────────────

    /**
     * General blur handler — validates every field except those
     * with dedicated hooks (phone, parent_phone, grade_id).
     */
    public function updated($propertyName): void
    {
        if (in_array($propertyName, ['phone', 'parent_phone', 'grade_id'])) {
            return; // Handled by dedicated hooks below
        }

        $this->validateOnly($propertyName);
    }

    /**
     * Phone field: normalize input (strip non-digits) then validate.
     * Also cross-validates parent_phone for the 'different' rule.
     */
    public function updatedPhone($value): void
    {
        $this->phone = preg_replace('/[^0-9]/', '', $value);

        $this->validateOnly('phone');

        // Re-validate parent_phone for the 'different' rule if it already has a value
        if (!empty($this->parent_phone)) {
            $this->validateOnly('parent_phone');
        }
    }

    /**
     * Parent phone field: normalize input (strip non-digits) then validate.
     */
    public function updatedParentPhone($value): void
    {
        $this->parent_phone = preg_replace('/[^0-9]/', '', $value);

        $this->validateOnly('parent_phone');
    }

    /**
     * Grade change: reset the stream selection and clear stale stream errors.
     * We always reset the selection to force the user to explicitly pick,
     * even when switching between two grades that share the same track list.
     * This is the safer UX choice — prevents accidental stale selections.
     */
    public function updatedGradeId($value): void
    {
        $this->stream = '';
        $this->resetErrorBag('stream');
    }

    // ── Computed: Available Streams for Selected Grade ───────────────────

    /**
     * Look up the currently selected grade name in GRADE_TRACK_MAP.
     * Returns an associative array of [stored_value => display_label],
     * or an empty array if the grade has no tracks.
     */
    #[Computed]
    public function availableStreams(): array
    {
        if (!$this->grade_id) {
            return [];
        }

        $grade = Grade::find($this->grade_id);

        if (!$grade) {
            return [];
        }

        $name = $grade->name;

        // Match the grade name against the configurable map
        foreach (self::GRADE_TRACK_MAP as $keyword => $tracks) {
            if (str_contains($name, $keyword)) {
                return $tracks;
            }
        }

        return [];
    }

    // ── Validation Rules ────────────────────────────────────────────────

    public function rules(): array
    {
        // Stream is only required when the selected grade actually has tracks
        $streamRules = ['nullable'];
        $streams = $this->availableStreams;

        if (!empty($streams)) {
            $streamRules = ['required', 'string', Rule::in(array_keys($streams))];
        }

        return [
            // Names: Arabic or English letters + spaces only, minimum 2 characters
            'first_name' => ['required', 'string', 'min:2', 'max:255', 'regex:/^[\p{L}\s]+$/u'],
            'last_name'  => ['required', 'string', 'min:2', 'max:255', 'regex:/^[\p{L}\s]+$/u'],

            // Email: standard email validation + uniqueness
            'email' => ['required', 'email', 'unique:users'],

            // Egyptian phone: exactly 11 digits, starts with 01 then 0/1/2/5
            'phone'        => ['required', 'string', 'regex:/^01[0125][0-9]{8}$/', 'unique:users'],
            'parent_phone' => ['required', 'string', 'regex:/^01[0125][0-9]{8}$/', 'different:phone'],

            // Dropdowns
            'governorate' => ['required', 'string', 'max:100'],
            'grade_id'    => ['required', 'exists:grades,id'],
            'stream'      => $streamRules,

            // Password: min 8 chars, at least one letter and one digit
            'password' => ['required', 'min:8', 'confirmed', 'regex:/^(?=.*[a-zA-Z\p{Arabic}])(?=.*\d).+$/u'],
        ];
    }

    // ── Validation Messages (Arabic) ────────────────────────────────────

    public function messages(): array
    {
        return [
            // ── Names ──
            'first_name.required' => 'لازم تكتب اسمك الأول',
            'first_name.min'      => 'الاسم الأول لازم يكون حرفين على الأقل',
            'first_name.regex'    => 'الاسم الأول لازم يكون حروف عربي أو إنجليزي بس (من غير أرقام أو رموز)',
            'last_name.required'  => 'لازم تكتب اسمك الأخير',
            'last_name.min'       => 'الاسم الأخير لازم يكون حرفين على الأقل',
            'last_name.regex'     => 'الاسم الأخير لازم يكون حروف عربي أو إنجليزي بس (من غير أرقام أو رموز)',

            // ── Email ──
            'email.required' => 'نسيت تكتب البريد الإلكتروني',
            'email.email'    => 'لازم البريد الإلكتروني يبقا صحيح (مثال: name@domain.com)',
            'email.unique'   => 'البريد الإلكتروني دا متسجل بيه قبل كدا',

            // ── Phone (Student) ──
            'phone.required' => 'نسيت تكتب رقم تليفونك',
            'phone.regex'    => 'رقم الهاتف لازم يكون رقم مصري صحيح (11 رقم يبدأ بـ 01)',
            'phone.unique'   => 'رقم الهاتف مسجل بالفعل علي الموقع',

            // ── Phone (Parent/Guardian) ──
            'parent_phone.required'  => 'لازم تكتب رقم تليفون ولي الأمر',
            'parent_phone.regex'     => 'رقم ولي الأمر لازم يكون رقم مصري صحيح (11 رقم يبدأ بـ 01)',
            'parent_phone.different' => 'مينفعش رقم ولي الأمر يكون نفس رقمك، اكتب رقم مختلف',

            // ── Dropdowns ──
            'governorate.required' => 'اختار محافظتك',
            'grade_id.required'    => 'اختار الصف الدراسي بتاعك',
            'stream.required'      => 'اختار الشعبة بتاعتك',

            // ── Password ──
            'password.required'  => 'لازم تكتب كلمة سر',
            'password.min'       => 'كلمة السر لازم تبقا 8 حروف على الأقل',
            'password.regex'     => 'كلمة السر لازم تحتوي على حرف واحد ورقم واحد على الأقل',
            'password.confirmed' => 'كلمة السر وتأكيد كلمة السر مش متطابقين',
        ];
    }

    // ── Form Submission ─────────────────────────────────────────────────

    public function register(AuthService $authService)
    {
        // Normalize phone inputs before final validation (strip any residual spaces)
        $this->phone = preg_replace('/[^0-9]/', '', $this->phone);
        $this->parent_phone = preg_replace('/[^0-9]/', '', $this->parent_phone);

        try {
            $this->validate();
        } catch (ValidationException $e) {
            // Dispatch browser event so the frontend can scroll to the first error
            $this->dispatch('scroll-to-first-error');
            throw $e;
        }

        $this->ensureIsNotRateLimited();

        $user = $authService->register([
            'name'         => $this->first_name . ' ' . $this->last_name,
            'email'        => $this->email,
            'phone'        => $this->phone,
            'parent_phone' => $this->parent_phone,
            'governorate'  => $this->governorate,
            'grade_id'     => $this->grade_id,
            'stream'       => $this->stream,
            'password'     => $this->password,
        ]);

        auth()->login($user);

        RateLimiter::clear($this->throttleKey());

        $this->dispatch('form-saved'); // Clear localStorage draft after successful registration

        return redirect()->route('home');
    }

    protected function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 3)) {
            RateLimiter::hit($this->throttleKey());
            return;
        }

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => 'محاولات تسجيل كثيرة جداً. يرجى المحاولة بعد ' . ceil($seconds / 60) . ' دقيقة.',
        ]);
    }

    protected function throttleKey(): string
    {
        return 'register|'.request()->ip();
    }

    // ── Render ───────────────────────────────────────────────────────────

    public function render()
    {
        $grades = Grade::where('status', 'active')->get();

        return view('livewire.auth.register', compact('grades'))->layout('layouts.auth');
    }
}
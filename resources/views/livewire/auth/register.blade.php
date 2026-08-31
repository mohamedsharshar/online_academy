<div class="max-w-xl w-full mx-auto" dir="rtl">
    {{-- Global Error Toast --}}
    @if ($errors->any())
        <div class="mb-6 bg-rose-50 dark:bg-rose-900/20 border border-rose-200 dark:border-rose-800 text-rose-600 dark:text-rose-400 p-4 rounded-xl flex items-start gap-3">
            <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <div class="text-sm font-medium">
                تأكد من البيانات المدخلة وحاول مرة أخرى.
            </div>
        </div>
    @endif

    <div class="text-right mb-10">
        <h2 class="text-2xl font-black mb-2 text-textColor dark:text-white lg:hidden">إنشاء حساب</h2>
        <p class="text-slate-500 dark:text-slate-400 font-medium">ادخل بياناتك بشكل صحيح للحصول على أفضل تجربة داخل الموقع</p>
    </div>

    <form wire:submit="register" class="space-y-6">

        {{-- Name row --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            {{-- First Name --}}
            <div>
                <label for="first_name" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">الاسم الأول</label>
                <div class="relative">
                    <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-slate-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                    <input wire:model.blur="first_name" id="first_name" type="text" placeholder="الاسم الأول" autocomplete="given-name" class="w-full bg-white dark:bg-darkSurface border {{ $errors->has('first_name') ? 'border-rose-400 dark:border-rose-500' : 'border-slate-200 dark:border-slate-700' }} rounded-xl py-3 pr-12 pl-4 text-textColor dark:text-white focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all shadow-sm">
                </div>
                @error('first_name') <span class="bg-rose-400 text-white text-sm px-4 py-2.5 rounded-lg mt-2 block w-full text-right shadow-sm font-bold">- {{ $message }}</span> @enderror
            </div>

            {{-- Last Name --}}
            <div>
                <label for="last_name" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">الاسم الأخير</label>
                <div class="relative">
                    <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-slate-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                    <input wire:model.blur="last_name" id="last_name" type="text" placeholder="الاسم الأخير" autocomplete="family-name" class="w-full bg-white dark:bg-darkSurface border {{ $errors->has('last_name') ? 'border-rose-400 dark:border-rose-500' : 'border-slate-200 dark:border-slate-700' }} rounded-xl py-3 pr-12 pl-4 text-textColor dark:text-white focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all shadow-sm">
                </div>
                @error('last_name') <span class="bg-rose-400 text-white text-sm px-4 py-2.5 rounded-lg mt-2 block w-full text-right shadow-sm font-bold">- {{ $message }}</span> @enderror
            </div>
        </div>

        {{-- Email Input --}}
        <div>
            <label for="email" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">البريد الإلكتروني</label>
            <div class="relative">
                <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-slate-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                </div>
                <input wire:model.blur="email" id="email" type="email" placeholder="example@email.com" autocomplete="email" class="w-full bg-white dark:bg-darkSurface border {{ $errors->has('email') ? 'border-rose-400 dark:border-rose-500' : 'border-slate-200 dark:border-slate-700' }} rounded-xl py-3 pr-12 pl-4 text-textColor dark:text-white focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all shadow-sm" dir="ltr">
            </div>
            @error('email') <span class="bg-rose-400 text-white text-sm px-4 py-2.5 rounded-lg mt-2 block w-full text-right shadow-sm font-bold">- {{ $message }}</span> @enderror
        </div>

        {{-- Phone row --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            {{-- Student Phone (Egyptian format: 01XXXXXXXXX) --}}
            <div>
                <label for="phone" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">رقم الهاتف</label>
                <div class="relative">
                    <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-slate-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    </div>
                    {{-- oninput strips non-digits on both typing and pasting --}}
                    <input wire:model.blur="phone"
                           id="phone"
                           type="tel"
                           inputmode="numeric"
                           placeholder="01xxxxxxxxx"
                           dir="ltr"
                           autocomplete="tel"
                           maxlength="11"
                           pattern="^01[0125][0-9]{8}$"
                           title="رقم هاتف مصري صحيح (11 رقم يبدأ بـ 01)"
                           oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                           class="w-full bg-white dark:bg-darkSurface border {{ $errors->has('phone') ? 'border-rose-400 dark:border-rose-500' : 'border-slate-200 dark:border-slate-700' }} rounded-xl py-3 pr-12 pl-4 text-textColor dark:text-white focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all shadow-sm">
                </div>
                @error('phone') <span class="bg-rose-400 text-white text-sm px-4 py-2.5 rounded-lg mt-2 block w-full text-right shadow-sm font-bold">- {{ $message }}</span> @enderror
            </div>

            {{-- Parent/Guardian Phone (Egyptian format: 01XXXXXXXXX) --}}
            <div>
                <label for="parent_phone" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">رقم ولي الأمر</label>
                <div class="relative">
                    <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-slate-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    </div>
                    {{-- oninput strips non-digits on both typing and pasting --}}
                    <input wire:model.blur="parent_phone"
                           id="parent_phone"
                           type="tel"
                           inputmode="numeric"
                           placeholder="01xxxxxxxxx"
                           dir="ltr"
                           autocomplete="tel"
                           maxlength="11"
                           pattern="^01[0125][0-9]{8}$"
                           title="رقم هاتف مصري صحيح (11 رقم يبدأ بـ 01)"
                           oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                           class="w-full bg-white dark:bg-darkSurface border {{ $errors->has('parent_phone') ? 'border-rose-400 dark:border-rose-500' : 'border-slate-200 dark:border-slate-700' }} rounded-xl py-3 pr-12 pl-4 text-textColor dark:text-white focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all shadow-sm">
                </div>
                @error('parent_phone') <span class="bg-rose-400 text-white text-sm px-4 py-2.5 rounded-lg mt-2 block w-full text-right shadow-sm font-bold">- {{ $message }}</span> @enderror
            </div>
        </div>

        {{-- Selects --}}
        <div class="space-y-4">
            {{-- Governorate --}}
            <div>
                <label for="governorate" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">المحافظة</label>
                <div class="relative">
                    <select wire:model.blur="governorate" id="governorate" class="w-full bg-white dark:bg-darkSurface border {{ $errors->has('governorate') ? 'border-rose-400 dark:border-rose-500' : 'border-slate-200 dark:border-slate-700' }} rounded-xl py-3 pr-4 pl-10 text-textColor dark:text-white focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all shadow-sm appearance-none cursor-pointer">
                        <option value="">اختر المحافظة...</option>
                        @php
                            $govs = ['القاهرة', 'الجيزة', 'الإسكندرية', 'الدقهلية', 'البحر الأحمر', 'البحيرة', 'الفيوم', 'الغربية', 'الإسماعيلية', 'المنوفية', 'المنيا', 'القليوبية', 'الوادي الجديد', 'السويس', 'أسوان', 'أسيوط', 'بني سويف', 'بورسعيد', 'دمياط', 'الشرقية', 'جنوب سيناء', 'كفر الشيخ', 'مطروح', 'الأقصر', 'قنا', 'شمال سيناء', 'سوهاج'];
                        @endphp
                        @foreach($govs as $gov)
                            <option value="{{ $gov }}">{{ $gov }}</option>
                        @endforeach
                    </select>
                    <svg class="w-5 h-5 absolute left-3 top-3.5 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </div>
                @error('governorate') <span class="bg-rose-400 text-white text-sm px-4 py-2.5 rounded-lg mt-2 block w-full text-right shadow-sm font-bold">- {{ $message }}</span> @enderror
            </div>

            {{-- Grade + Track row (always both visible, Track conditionally disabled) --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                {{-- Grade (الصف الدراسي) --}}
                <div>
                    <label for="grade_id" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">الصف الدراسي</label>
                    <div class="relative">
                        <select wire:model.live="grade_id" id="grade_id" class="w-full bg-white dark:bg-darkSurface border {{ $errors->has('grade_id') ? 'border-rose-400 dark:border-rose-500' : 'border-slate-200 dark:border-slate-700' }} rounded-xl py-3 pr-4 pl-10 text-textColor dark:text-white focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all shadow-sm appearance-none cursor-pointer">
                            <option value="">اختر الصف...</option>
                            @foreach($grades as $grade)
                                <option value="{{ $grade->id }}">{{ $grade->name }}</option>
                            @endforeach
                        </select>
                        <svg class="w-5 h-5 absolute left-3 top-3.5 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                    @error('grade_id') <span class="bg-rose-400 text-white text-sm px-4 py-2.5 rounded-lg mt-2 block w-full text-right shadow-sm font-bold">- {{ $message }}</span> @enderror
                </div>

                {{-- Track (الشعبة) — always visible, disabled when no tracks --}}
                <div>
                    <label for="stream" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">الشعبة</label>
                    <div class="relative">
                        @if(!empty($this->availableStreams))
                            {{-- Enabled: grade has tracks --}}
                            <select wire:model.blur="stream" id="stream" class="w-full bg-white dark:bg-darkSurface border {{ $errors->has('stream') ? 'border-rose-400 dark:border-rose-500' : 'border-slate-200 dark:border-slate-700' }} rounded-xl py-3 pr-4 pl-10 text-textColor dark:text-white focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all shadow-sm appearance-none cursor-pointer">
                                <option value="">اختر الشعبة...</option>
                                @foreach($this->availableStreams as $val => $label)
                                    <option value="{{ $val }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        @else
                            {{-- Disabled: grade has no tracks --}}
                            <select disabled id="stream" class="w-full bg-slate-100 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 rounded-xl py-3 pr-4 pl-10 text-slate-400 dark:text-slate-500 transition-all shadow-sm appearance-none cursor-not-allowed opacity-60">
                                <option value="">لا يوجد شعب لهذا الصف</option>
                            </select>
                        @endif
                        <svg class="w-5 h-5 absolute left-3 top-3.5 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                    @error('stream') <span class="bg-rose-400 text-white text-sm px-4 py-2.5 rounded-lg mt-2 block w-full text-right shadow-sm font-bold">- {{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        {{-- Password row --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div x-data="{ show: false }">
                <label for="password" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">كلمة السر</label>
                <div class="relative">
                    <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-slate-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </div>
                    <input wire:model.blur="password" id="password" :type="show ? 'text' : 'password'" placeholder="••••••••" autocomplete="new-password" class="w-full bg-white dark:bg-darkSurface border {{ $errors->has('password') ? 'border-rose-400 dark:border-rose-500' : 'border-slate-200 dark:border-slate-700' }} rounded-xl py-3 pr-12 pl-12 text-textColor dark:text-white focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all shadow-sm">
                    <button type="button" @click="show = !show" class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 hover:text-primary transition-colors">
                        <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        <svg x-show="show" style="display:none;" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path></svg>
                    </button>
                </div>
                @error('password') <span class="bg-rose-400 text-white text-sm px-4 py-2.5 rounded-lg mt-2 block w-full text-right shadow-sm font-bold">- {{ $message }}</span> @enderror
            </div>

            <div x-data="{ show: false }">
                <label for="password_confirmation" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">تأكيد كلمة السر</label>
                <div class="relative">
                    <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-slate-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </div>
                    <input wire:model.blur="password_confirmation" id="password_confirmation" :type="show ? 'text' : 'password'" placeholder="••••••••" autocomplete="new-password" class="w-full bg-white dark:bg-darkSurface border rounded-xl py-3 pr-12 pl-12 text-textColor dark:text-white focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all shadow-sm border-slate-200 dark:border-slate-700">
                    <button type="button" @click="show = !show" class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 hover:text-primary transition-colors">
                        <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        <svg x-show="show" style="display:none;" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path></svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Register Button -->
        <button type="submit" class="w-full bg-secondaryBtn hover:bg-secondaryBtn/90 text-white font-bold py-3.5 rounded-xl transition-all shadow-lg mt-6 text-lg relative flex items-center justify-center">
            <span wire:loading.remove wire:target="register">إنشاء الحساب</span>
            <span wire:loading wire:target="register" class="flex items-center gap-2">
                <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                جاري الإنشاء...
            </span>
        </button>
    </form>

    <div class="mt-8 text-center text-sm font-medium text-slate-500 dark:text-slate-400">
        لديك حساب بالفعل؟ 
        <a href="{{ route('login') }}" wire:navigate class="text-accentOrange font-bold hover:underline">سجل الدخول الآن!</a>
    </div>

    {{-- Scroll to first validation error on failed submission --}}
    @script
    <script>
        $wire.on('scroll-to-first-error', () => {
            // Wait for Livewire to finish rendering the error messages in the DOM
            setTimeout(() => {
                const firstError = document.querySelector('.bg-rose-400');
                if (firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    // Try to focus the input inside the parent field container
                    const fieldContainer = firstError.closest('div')?.querySelector('input, select');
                    if (fieldContainer) {
                        fieldContainer.focus();
                    }
                }
            }, 150);
        });
    </script>
    @endscript
</div>
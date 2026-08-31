<div class="max-w-4xl mx-auto space-y-8 pb-10">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-6 gap-4">
        <div>
            <h3 class="text-2xl font-black dark:text-white mb-2 flex items-center gap-2">
                <i class="fa-solid fa-gear text-slate-500"></i>
                الإعدادات
            </h3>
            <p class="text-sm text-slate-500 dark:text-slate-400 font-medium">قم بإدارة معلومات حسابك الشخصي وكلمة المرور وتفضيلاتك.</p>
        </div>
    </div>

    <!-- معلومات الملف الشخصي -->
    <div class="bg-white dark:bg-darkCard rounded-3xl border border-gray-100 dark:border-slate-800 p-6 md:p-8 shadow-sm">
        <div class="mb-6 border-b border-gray-100 dark:border-slate-800 pb-4">
            <h3 class="text-lg font-black text-slate-900 dark:text-white flex items-center gap-2">
                <i class="fa-regular fa-user text-primary"></i>
                المعلومات الشخصية
            </h3>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">قم بتحديث معلوماتك الشخصية لتبقى على تواصل دائم.</p>
        </div>

        <form wire:submit.prevent="updateProfile" class="space-y-6">
            @if (session()->has('profile_message'))
                <div class="bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 p-4 rounded-xl text-sm font-bold flex items-center gap-2">
                    <i class="fa-solid fa-circle-check"></i>
                    {{ session('profile_message') }}
                </div>
            @endif
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">الاسم بالكامل</label>
                    <input wire:model.defer="name" id="name" type="text" class="w-full bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors text-slate-700 dark:text-slate-200" placeholder="أدخل اسمك الكامل" />
                    @error('name') <span class="text-rose-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">البريد الإلكتروني</label>
                    <input wire:model.defer="email" id="email" type="email" disabled class="w-full bg-slate-100 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 text-slate-500 dark:text-slate-400 cursor-not-allowed text-left dir-ltr" />
                </div>
                
                <div>
                    <label for="phone" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">رقم الهاتف</label>
                    <input wire:model.defer="phone" id="phone" type="tel" class="w-full bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors text-slate-700 dark:text-slate-200 text-left dir-ltr" placeholder="01xxxxxxxxx" oninput="this.value = this.value.replace(/[^0-9]/g, '')" maxlength="11" pattern="^01[0125][0-9]{8}$" title="رقم هاتف مصري صحيح (11 رقم يبدأ بـ 01)" />
                    @error('phone') <span class="text-rose-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="birth_date" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">تاريخ الميلاد</label>
                    <input wire:model.defer="birth_date" id="birth_date" type="date" class="w-full bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors text-slate-700 dark:text-slate-200" />
                    @error('birth_date') <span class="text-rose-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="gender" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">الجنس</label>
                    <select wire:model.defer="gender" id="gender" class="w-full bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors text-slate-700 dark:text-slate-200">
                        <option value="">اختر الجنس</option>
                        <option value="male">ذكر</option>
                        <option value="female">أنثى</option>
                    </select>
                    @error('gender') <span class="text-rose-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="governorate" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">المحافظة / المدينة</label>
                    <input wire:model.defer="governorate" id="governorate" type="text" class="w-full bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors text-slate-700 dark:text-slate-200" placeholder="مثال: القاهرة" />
                    @error('governorate') <span class="text-rose-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <label for="timezone" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">المنطقة الزمنية</label>
                    <select wire:model.defer="timezone" id="timezone" class="w-full bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors text-slate-700 dark:text-slate-200">
                        <option value="UTC">توقيت جرينتش (UTC)</option>
                        <option value="Africa/Cairo">توقيت القاهرة</option>
                        <option value="Asia/Riyadh">توقيت الرياض</option>
                        <option value="Asia/Dubai">توقيت دبي</option>
                    </select>
                </div>
                
                <div>
                    <label for="language" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">لغة العرض</label>
                    <select wire:model.defer="language" id="language" class="w-full bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors text-slate-700 dark:text-slate-200">
                        <option value="ar">العربية</option>
                        <option value="en">الإنجليزية (English)</option>
                    </select>
                </div>
            </div>
            
            <div>
                <label for="bio" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">نبذة شخصية (Bio)</label>
                <textarea wire:model.defer="bio" id="bio" rows="4" class="w-full bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors text-slate-700 dark:text-slate-200" placeholder="اكتب نبذة مختصرة عن نفسك..."></textarea>
            </div>

            <div class="flex justify-end pt-4">
                <button type="submit" class="bg-primary hover:bg-primaryDark text-white px-8 py-3 rounded-xl font-bold transition-all shadow-md shadow-primary/30 flex items-center gap-2">
                    <i class="fa-solid fa-save"></i>
                    حفظ التعديلات
                </button>
            </div>
        </form>
    </div>

    <!-- تغيير كلمة المرور -->
    <div class="bg-white dark:bg-darkCard rounded-3xl border border-gray-100 dark:border-slate-800 p-6 md:p-8 shadow-sm">
        <div class="mb-6 border-b border-gray-100 dark:border-slate-800 pb-4">
            <h3 class="text-lg font-black text-slate-900 dark:text-white flex items-center gap-2">
                <i class="fa-solid fa-lock text-primary"></i>
                تغيير كلمة المرور
            </h3>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">تأكد من استخدام كلمة مرور قوية للحفاظ على أمان حسابك.</p>
        </div>

        <form wire:submit.prevent="updatePassword" class="space-y-6">
            @if (session()->has('password_message'))
                <div class="bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 p-4 rounded-xl text-sm font-bold flex items-center gap-2">
                    <i class="fa-solid fa-shield-check"></i>
                    {{ session('password_message') }}
                </div>
            @endif
            
            <div class="space-y-5">
                <div>
                    <label for="current_password" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">كلمة المرور الحالية</label>
                    <input wire:model.defer="current_password" id="current_password" type="password" class="w-full bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors text-slate-700 dark:text-slate-200" placeholder="••••••••" />
                    @error('current_password') <span class="text-rose-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="new_password" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">كلمة المرور الجديدة</label>
                        <input wire:model.defer="password" id="new_password" type="password" class="w-full bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors text-slate-700 dark:text-slate-200" placeholder="••••••••" />
                        @error('password') <span class="text-rose-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">تأكيد كلمة المرور الجديدة</label>
                        <input wire:model.defer="password_confirmation" id="password_confirmation" type="password" class="w-full bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors text-slate-700 dark:text-slate-200" placeholder="••••••••" />
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-4">
                <button type="submit" class="bg-slate-800 dark:bg-slate-700 hover:bg-slate-900 dark:hover:bg-slate-600 text-white px-8 py-3 rounded-xl font-bold transition-all shadow-md flex items-center gap-2">
                    <i class="fa-solid fa-key"></i>
                    تغيير كلمة المرور
                </button>
            </div>
        </form>
    </div>
</div>
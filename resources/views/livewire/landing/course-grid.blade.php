<div class="relative">
    <!-- Loading Overlay -->
    <div wire:loading class="absolute inset-0 z-50 bg-white/50 dark:bg-darkBg/50 backdrop-blur-sm rounded-3xl flex items-center justify-center">
        <div class="w-12 h-12 border-4 border-primary border-t-transparent rounded-full animate-spin"></div>
    </div>

    <!-- Section Heading & Filters -->
    <div class="mb-16">
        <!-- Heading -->
        <div class="text-center max-w-2xl mx-auto mb-10">
            <h2 class="text-3xl md:text-4xl font-black mb-4 text-primary">محتوى مسارات</h2>
            <p class="text-base md:text-lg text-slate-500 dark:text-slate-400 font-medium leading-relaxed">
                كل اللي عليك تعمله عشان توصل للمحتوى اللي انت عايزه تختار سنتك الدراسية وتختار المادة العلمية المراد إظهار كورساتها .. مش هنسيبك لوحدك
            </p>
        </div>
        
        <!-- Clear Filters Button -->
        <div class="flex justify-center mb-8">
            <button wire:click="clearFilters" class="flex items-center gap-2 text-red-500 bg-red-50 hover:bg-red-100 dark:bg-red-500/10 dark:hover:bg-red-500/20 px-5 py-2.5 rounded-xl font-bold text-sm transition-colors border border-red-100 dark:border-red-500/20">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                مسح الفلاتر
            </button>
        </div>

        <!-- Filters Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 max-w-6xl mx-auto">
            
            <!-- Category 1: Grade/Stage (Purple Theme) -->
            <div class="relative border-[1.5px] border-purple-200 dark:border-purple-500/20 rounded-2xl p-6 pt-8 bg-white/40 dark:bg-darkSurface/40">
                <span class="absolute -top-3 right-6 bg-lightBg dark:bg-darkBg px-3 text-purple-600 dark:text-purple-400 font-bold text-sm">المرحلة الدراسية</span>
                <div class="flex flex-wrap gap-2 justify-center lg:justify-start">
                    <button wire:click="clearFilters" class="px-5 py-2.5 rounded-xl font-bold text-sm transition-all shadow-sm {{ is_null($selectedGrade) ? 'bg-purple-600 dark:bg-purple-500 text-white' : 'bg-white dark:bg-darkSurface border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:border-purple-600 hover:text-purple-600 dark:hover:border-purple-400 dark:hover:text-purple-400' }}">جميع المراحل</button>
                    @foreach($grades as $grade)
                        <button wire:click="selectGrade({{ $grade->id }})" class="px-5 py-2.5 rounded-xl font-bold text-sm transition-all shadow-sm {{ $selectedGrade === $grade->id ? 'bg-purple-600 dark:bg-purple-500 text-white' : 'bg-white dark:bg-darkSurface border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:border-purple-600 hover:text-purple-600 dark:hover:border-purple-400 dark:hover:text-purple-400' }}">{{ $grade->name }}</button>
                    @endforeach
                </div>
            </div>

            <!-- Category 2: Subject (Primary Teal Theme) -->
            <div class="relative border-[1.5px] border-primary/30 dark:border-primary/20 rounded-2xl p-6 pt-8 bg-white/40 dark:bg-darkSurface/40">
                <span class="absolute -top-3 right-6 bg-lightBg dark:bg-darkBg px-3 text-primary font-bold text-sm">المادة</span>
                <div class="flex flex-wrap gap-2 justify-center lg:justify-start">
                    <button wire:click="$set('selectedSubject', null)" class="px-5 py-2.5 rounded-xl font-bold text-sm transition-all shadow-sm {{ is_null($selectedSubject) ? 'bg-primary text-white' : 'bg-white dark:bg-darkSurface border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:border-primary hover:text-primary' }}">جميع المواد</button>
                    @foreach($subjects as $subject)
                        <button wire:click="selectSubject({{ $subject->id }})" class="px-5 py-2.5 rounded-xl font-bold text-sm transition-all shadow-sm {{ $selectedSubject === $subject->id ? 'bg-primary text-white' : 'bg-white dark:bg-darkSurface border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:border-primary hover:text-primary' }}">{{ $subject->name }}</button>
                    @endforeach
                </div>
            </div>

            <!-- Category 3: Teacher (Orange Theme) -->
            <div class="relative border-[1.5px] border-orange-200 dark:border-orange-500/20 rounded-2xl p-6 pt-8 bg-white/40 dark:bg-darkSurface/40">
                <span class="absolute -top-3 right-6 bg-lightBg dark:bg-darkBg px-3 text-orange-500 dark:text-orange-400 font-bold text-sm">المدرس</span>
                <div class="flex flex-wrap gap-2 justify-center lg:justify-start">
                    <button wire:click="$set('selectedTeacher', null)" class="px-5 py-2.5 rounded-xl font-bold text-sm transition-all shadow-sm {{ is_null($selectedTeacher) ? 'bg-orange-500 text-white' : 'bg-white dark:bg-darkSurface border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:border-orange-500 hover:text-orange-500 dark:hover:border-orange-400 dark:hover:text-orange-400' }}">جميع المدرسين</button>
                    @foreach($teachers as $teacher)
                        <button wire:click="selectTeacher({{ $teacher->user_id }})" class="px-5 py-2.5 rounded-xl font-bold text-sm transition-all shadow-sm {{ $selectedTeacher === $teacher->user_id ? 'bg-orange-500 text-white' : 'bg-white dark:bg-darkSurface border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:border-orange-500 hover:text-orange-500 dark:hover:border-orange-400 dark:hover:text-orange-400' }}">{{ $teacher->user->name ?? 'مدرس' }}</button>
                    @endforeach
                </div>
            </div>

        </div>
    </div>

    <!-- Course Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($courses as $course)
        <div class="relative bg-white dark:bg-darkSurface rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-300 overflow-hidden group flex flex-col">
            <div class="relative h-52 bg-slate-200 dark:bg-slate-800 overflow-hidden">
                @if($course->display_image_url)
                    <img src="{{ $course->display_image_url }}" alt="{{ $course->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 opacity-90">
                @else
                    <div class="w-full h-full flex items-center justify-center text-slate-400">
                        <i class="fa-solid fa-book-open text-5xl opacity-30"></i>
                    </div>
                @endif
                @if($course->is_featured)
                <div class="absolute top-4 right-4 bg-white/90 dark:bg-darkSurface/90 backdrop-blur text-primary text-xs font-bold px-3 py-1.5 rounded-lg shadow-sm">
                    مثبت
                </div>
                @endif
                @if($course->discount > 0)
                <div class="absolute top-4 left-4 bg-red-500 text-white text-xs font-bold px-3 py-1.5 rounded-lg shadow-sm">
                    خصم {{ rtrim(rtrim(number_format($course->discount, 2), '0'), '.') }}%
                </div>
                @endif
            </div>

            <div class="p-6 flex flex-col flex-grow">
                <!-- Meta -->
                <div class="flex items-center justify-between text-xs font-bold text-slate-400 dark:text-slate-500 mb-3">
                    <span class="flex items-center gap-1">
                        <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        {{ $course->rating ?? '5.0' }}
                    </span>
                    <span class="bg-primary/10 text-primary px-2.5 py-1 rounded-md">{{ $course->subject->name ?? 'مادة' }}</span>
                </div>

                <!-- Title -->
                <h3 class="text-xl font-bold mb-2 line-clamp-2">{{ $course->title }}</h3>
                <p class="text-slate-500 dark:text-slate-400 text-sm mb-6 line-clamp-2 leading-relaxed">
                    {{ $course->short_description ?? 'شرح تفصيلي شامل للمادة العلمية.' }}
                </p>

                <!-- Footer (Instructor & Price) -->
                <div class="mt-auto pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <img src="{{ $course->teacher?->avatar ? asset('storage/' . $course->teacher->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($course->teacher?->name ?? 'M').'&background=0D8ABC&color=fff' }}" alt="Instructor" class="w-8 h-8 rounded-full object-cover">
                        <span class="text-sm font-bold text-slate-700 dark:text-slate-300">{{ $course->teacher?->name ?? 'مدرس' }}</span>
                    </div>
                    <div class="text-left flex flex-col">
                        @if($course->is_free)
                            <span class="text-xl font-black text-green-500">مجاناً</span>
                        @else
                            <div class="flex items-center gap-2">
                                @if($course->discount > 0)
                                    <span class="text-sm text-slate-400 line-through">{{ rtrim(rtrim(number_format($course->price, 2), '0'), '.') }}</span>
                                    <span class="text-xl font-black text-primary">{{ rtrim(rtrim(number_format($course->price - ($course->price * $course->discount / 100), 2), '0'), '.') }} ج.م</span>
                                @else
                                    <span class="text-xl font-black text-primary">{{ rtrim(rtrim(number_format($course->price, 2), '0'), '.') }} ج.م</span>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <!-- Overlay Link -->
            <a href="{{ route('course.show', $course->slug) }}" class="absolute inset-0 z-10"><span class="sr-only">عرض التفاصيل</span></a>
        </div>
        @empty
        <div class="col-span-full py-20 text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-400 mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
            </div>
            <h3 class="text-xl font-bold mb-2">لا يوجد كورسات متاحة</h3>
            <p class="text-slate-500">لم يتم العثور على كورسات تتطابق مع الفلاتر المحددة.</p>
        </div>
        @endforelse
    </div>
</div>

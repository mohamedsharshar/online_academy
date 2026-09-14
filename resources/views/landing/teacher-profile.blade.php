<x-marketing-layout>
    <x-slot:seo>
        <x-seo title="{{ $teacher->user->name }} | منصة مسارات" description="كورسات المدرس {{ $teacher->user->name }} على منصة مسارات." />
    </x-slot:seo>

    <!-- Teacher Profile Header -->
    <div class="pt-32 pb-12 bg-slate-50 dark:bg-[#0A101A]">
        <div class="max-w-5xl mx-auto px-4">
            <div class="bg-white dark:bg-darkSurface rounded-3xl p-8 md:p-12 shadow-sm border border-slate-100 dark:border-slate-800 flex flex-col md:flex-row items-center gap-8">
                <!-- Avatar -->
                <div class="relative w-32 h-32 md:w-40 md:h-40 flex-shrink-0">
                    <img src="{{ $teacher->user->avatar_url ?? 'https://ui-avatars.com/api/?name='.urlencode($teacher->user->name).'&color=7F9CF5&background=EBF4FF' }}" alt="{{ $teacher->user->name }}" class="w-full h-full rounded-full object-cover border-4 border-white dark:border-darkBg shadow-lg">
                    @if($teacher->rating && $teacher->rating >= 4.5)
                        <div class="absolute bottom-2 right-2 bg-yellow-400 text-white rounded-full p-1.5 border-2 border-white dark:border-darkBg" title="مدرس متميز">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        </div>
                    @endif
                </div>

                <!-- Info -->
                <div class="text-center md:text-right flex-grow">
                    <h1 class="text-3xl md:text-4xl font-extrabold text-sahaba-dark dark:text-white mb-2">{{ $teacher->user->name }}</h1>
                    <p class="text-lg text-primary font-medium mb-4">{{ $teacher->specialization ?? 'مدرس متميز' }}</p>
                    
                    @if($teacher->bio)
                        <p class="text-slate-600 dark:text-slate-400 max-w-2xl mx-auto md:mx-0 leading-relaxed mb-6">
                            {{ $teacher->bio }}
                        </p>
                    @endif
                    
                    <div class="flex flex-wrap items-center justify-center md:justify-start gap-6 text-sm font-bold text-slate-500 dark:text-slate-400">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-book-open text-primary"></i>
                            <span>{{ $courses->count() }} كورس</span>
                        </div>
                        @if($teacher->experience)
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-briefcase text-primary"></i>
                            <span>{{ $teacher->experience }} سنوات خبرة</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Teacher's Courses -->
    <section class="py-16 bg-white dark:bg-[#0A101A] min-h-[50vh]">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl md:text-3xl font-black text-slate-800 dark:text-white mb-8 border-r-4 border-primary pr-4">كورسات المدرس</h2>
            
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
                        @if($course->has_discount)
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

                        <!-- Footer (Price) -->
                        <div class="mt-auto pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between">
                            <div class="text-right flex flex-col w-full">
                                @if($course->is_free)
                                    <span class="text-xl font-black text-green-500">مجاناً</span>
                                @else
                                    <div class="flex flex-row-reverse items-center justify-between w-full">
                                        @if($course->has_discount)
                                            <span class="text-xl font-black text-primary">{{ $course->formatted_price }}</span>
                                            <span class="text-sm text-slate-400 line-through">{{ rtrim(rtrim(number_format($course->price, 2), '0'), '.') }} ج.م</span>
                                        @else
                                            <span class="text-xl font-black text-primary">{{ $course->formatted_price }}</span>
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
                    <h3 class="text-xl font-bold mb-2">لا توجد كورسات حالياً</h3>
                    <p class="text-slate-500">لم يقم هذا المدرس بنشر أي كورسات حتى الآن.</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>
</x-marketing-layout>

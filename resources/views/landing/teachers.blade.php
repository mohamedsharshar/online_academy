<x-marketing-layout>
    <x-slot:seo>
        <x-seo title="المدرسين | منصة مسارات" description="تعرف على نخبة من أفضل المدرسين في منصة مسارات." />
    </x-slot:seo>

    <!-- Header Section -->
    <div class="pt-32 pb-12 bg-slate-50 dark:bg-[#0A101A]">
        <div class="max-w-7xl mx-auto px-4 text-center" data-aos="fade-up">
            <h1 class="text-4xl md:text-5xl font-extrabold text-sahaba-dark dark:text-white mb-6">نخبة المدرسين</h1>
            <p class="text-xl text-slate-600 dark:text-slate-400 max-w-2xl mx-auto">تعلم مع أفضل الكفاءات التعليمية المتخصصة لضمان تفوقك</p>
        </div>
    </div>

    <!-- Teachers Grid -->
    <section class="py-12 bg-white dark:bg-[#0A101A] min-h-[50vh]">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
            @if($teachers->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    @foreach($teachers as $teacher)
                        <a href="{{ route('teacher.profile', $teacher->user->id) }}" class="block h-full">
                            <div class="bg-lightBg dark:bg-darkBg rounded-3xl p-8 text-center shadow-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-300 cursor-pointer border border-slate-100 dark:border-slate-800 h-full flex flex-col">
                                <div class="relative w-28 h-28 mx-auto mb-6 flex-shrink-0">
                                    <img src="{{ $teacher->user->avatar_url ?? 'https://ui-avatars.com/api/?name='.urlencode($teacher->user->name).'&color=7F9CF5&background=EBF4FF' }}" alt="{{ $teacher->user->name }}" class="w-full h-full rounded-full object-cover border-4 border-white dark:border-darkSurface shadow-lg">
                                    @if($teacher->rating && $teacher->rating >= 4.5)
                                        <div class="absolute bottom-0 right-0 bg-yellow-400 text-white rounded-full p-1 border-2 border-white dark:border-darkSurface" title="مدرس متميز">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                        </div>
                                    @endif
                                </div>
                                <h3 class="text-xl font-bold mb-1">{{ $teacher->user->name }}</h3>
                                <p class="text-sm text-primary font-medium mb-4">{{ $teacher->specialization ?? 'مدرس' }}</p>
                                
                                @if($teacher->bio)
                                    <p class="text-xs text-slate-500 dark:text-slate-400 line-clamp-2 mt-auto">
                                        {{ $teacher->bio }}
                                    </p>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="text-center py-20">
                    <div class="w-24 h-24 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-12 h-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-800 dark:text-white mb-2">لا يوجد مدرسين حالياً</h3>
                    <p class="text-slate-500">جاري إضافة نخبة من المدرسين قريباً.</p>
                </div>
            @endif
        </div>
    </section>
</x-marketing-layout>
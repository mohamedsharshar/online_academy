<div class="max-w-7xl mx-auto space-y-8 pb-10">
    
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-6 gap-4">
        <div>
            <h3 class="text-2xl font-black dark:text-white mb-2 flex items-center gap-2">
                <i class="fa-solid fa-heart text-rose-500"></i>
                الكورسات المفضلة
            </h3>
            <p class="text-sm text-slate-500 dark:text-slate-400 font-medium">قائمة بالكورسات التي قمت بحفظها للرجوع إليها لاحقاً.</p>
        </div>
    </div>

    @if($favorites->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($favorites as $favorite)
                @if($favorite->favorable)
                <div class="bg-white dark:bg-darkCard rounded-3xl border border-gray-100 dark:border-slate-800 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group flex flex-col relative">
                    <!-- زر إزالة من المفضلة -->
                    <button wire:click="removeFavorite({{ $favorite->id }})" class="absolute top-4 left-4 z-10 w-10 h-10 bg-white/80 dark:bg-slate-800/80 backdrop-blur-sm rounded-full flex items-center justify-center text-rose-500 hover:text-rose-600 hover:bg-white dark:hover:bg-slate-700 shadow-sm transition-all" title="إزالة من المفضلة">
                        <i class="fa-solid fa-heart"></i>
                    </button>

                    <!-- صورة الكورس -->
                    <div class="aspect-video relative overflow-hidden bg-slate-100 dark:bg-slate-800">
                        @if($favorite->favorable->cover_image)
                            <img src="{{ asset('storage/' . $favorite->favorable->cover_image) }}" alt="{{ $favorite->favorable->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <i class="fa-solid fa-play-circle text-6xl text-slate-300 dark:text-slate-600"></i>
                            </div>
                        @endif
                        
                        <!-- القسم الدراسي -->
                        @if($favorite->favorable->subject)
                            <div class="absolute top-4 right-4 px-3 py-1 bg-white/90 dark:bg-slate-800/90 backdrop-blur text-xs font-bold rounded-lg text-primary shadow-sm">
                                {{ $favorite->favorable->subject->name ?? 'غير محدد' }}
                            </div>
                        @endif
                    </div>
                    
                    <!-- تفاصيل الكورس -->
                    <div class="p-6 flex flex-col flex-1">
                        <h4 class="text-lg font-black text-slate-800 dark:text-white mb-2 line-clamp-2">{{ $favorite->favorable->title }}</h4>
                        
                        <div class="flex items-center gap-2 mb-4 text-sm text-slate-500 dark:text-slate-400 font-medium">
                            <div class="w-6 h-6 rounded-full bg-slate-200 dark:bg-slate-700 overflow-hidden flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-chalkboard-user text-xs"></i>
                            </div>
                            <span class="truncate">أ. {{ $favorite->favorable->teacher->name ?? 'غير محدد' }}</span>
                        </div>
                        
                        <div class="mt-auto flex items-center justify-between pt-4 border-t border-gray-100 dark:border-slate-800">
                            <div class="font-black text-lg text-slate-800 dark:text-white">
                                {{ number_format($favorite->favorable->price, 2) }} <span class="text-sm font-medium text-slate-500">ج.م</span>
                            </div>
                            <a href="{{ route('course.learn', $favorite->favorable->slug) }}" class="bg-primary/10 text-primary hover:bg-primary hover:text-white font-bold px-4 py-2 rounded-xl transition-colors text-sm">
                                عرض الكورس
                            </a>
                        </div>
                    </div>
                </div>
                @endif
            @endforeach
        </div>
        
        @if($favorites->hasPages())
            <div class="mt-8">
                {{ $favorites->links() }}
            </div>
        @endif
    @else
        <div class="flex flex-col items-center justify-center py-20 px-4 text-center bg-white dark:bg-darkCard rounded-2xl border border-gray-100 dark:border-slate-800">
            <div class="w-24 h-24 rounded-full bg-rose-50 dark:bg-rose-500/10 flex items-center justify-center mb-4 shadow-sm">
                <i class="fa-solid fa-heart-crack text-4xl text-rose-300 dark:text-rose-500"></i>
            </div>
            <h3 class="text-xl font-bold dark:text-white mb-2">لا توجد كورسات في المفضلة</h3>
            <p class="text-slate-500 max-w-md">قم بتصفح الكورسات المتاحة واضغط على أيقونة القلب لحفظها هنا والعودة إليها لاحقاً.</p>
            <a href="{{ route('courses') }}" class="mt-6 bg-rose-500 hover:bg-rose-600 text-white px-6 py-2 rounded-xl font-bold transition-colors shadow-md shadow-rose-500/30">
                تصفح الكورسات
            </a>
        </div>
    @endif
</div>

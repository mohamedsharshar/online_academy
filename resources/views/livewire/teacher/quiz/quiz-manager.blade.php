<div class="space-y-6" x-data="{ activeTab: @entangle('activeTab') }">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <a href="{{ route('teacher.quizzes') }}" class="text-gray-500 hover:text-primary transition-colors">
                    <i class="fa-solid fa-arrow-right"></i> الاختبارات
                </a>
                <span class="text-gray-400">/</span>
                <span class="text-sm text-primary bg-primary/10 px-2 py-0.5 rounded-full font-medium">إدارة</span>
            </div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $quiz->title }}</h2>
        </div>
        <div class="flex items-center gap-3">
            <button wire:click="togglePublish" class="px-4 py-2 rounded-xl font-medium transition-colors flex items-center gap-2 {{ $quiz->quiz_status === 'published' ? 'bg-yellow-100 text-yellow-700 hover:bg-yellow-200 dark:bg-yellow-900/30 dark:text-yellow-400' : 'bg-green-100 text-green-700 hover:bg-green-200 dark:bg-green-900/30 dark:text-green-400' }}">
                <i class="fa-solid {{ $quiz->quiz_status === 'published' ? 'fa-eye-slash' : 'fa-eye' }}"></i>
                <span>{{ $quiz->quiz_status === 'published' ? 'إلغاء النشر' : 'نشر الاختبار' }}</span>
            </button>
            <a href="{{ route('teacher.quizzes.edit', $quiz->id) }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 dark:bg-gray-800 dark:hover:bg-gray-700 dark:text-gray-300 px-4 py-2 rounded-xl font-medium transition-colors flex items-center gap-2">
                <i class="fa-solid fa-gear"></i>
                <span>الإعدادات</span>
            </a>
        </div>
    </div>

    @if (session()->has('error'))
        <div class="p-4 rounded-2xl bg-red-50 text-red-700 dark:bg-red-900/30 dark:text-red-400 border border-red-100 dark:border-red-800 flex items-center gap-3">
            <i class="fa-solid fa-circle-exclamation text-lg"></i>
            <p>{{ session('error') }}</p>
        </div>
    @endif
    @if (session()->has('message'))
        <div class="p-4 rounded-2xl bg-green-50 text-green-700 dark:bg-green-900/30 dark:text-green-400 border border-green-100 dark:border-green-800 flex items-center gap-3">
            <i class="fa-solid fa-check-circle text-lg"></i>
            <p>{{ session('message') }}</p>
        </div>
    @endif

    <!-- Summary Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-[#080C14] rounded-2xl p-5 border border-gray-100 dark:border-gray-800 flex items-center gap-4">
            <div class="w-12 h-12 bg-primary/10 text-primary rounded-xl flex items-center justify-center text-xl">
                <i class="fa-solid fa-clipboard-question"></i>
            </div>
            <div>
                <div class="text-sm text-gray-500 dark:text-gray-400">عدد الأسئلة</div>
                <div class="text-xl font-bold text-gray-900 dark:text-white">{{ $quiz->questions()->count() }}</div>
            </div>
        </div>
        <div class="bg-white dark:bg-[#080C14] rounded-2xl p-5 border border-gray-100 dark:border-gray-800 flex items-center gap-4">
            <div class="w-12 h-12 bg-green-500/10 text-green-500 rounded-xl flex items-center justify-center text-xl">
                <i class="fa-solid fa-check-double"></i>
            </div>
            <div>
                <div class="text-sm text-gray-500 dark:text-gray-400">درجة النجاح</div>
                <div class="text-xl font-bold text-gray-900 dark:text-white">{{ $quiz->passing_score }}%</div>
            </div>
        </div>
        <div class="bg-white dark:bg-[#080C14] rounded-2xl p-5 border border-gray-100 dark:border-gray-800 flex items-center gap-4">
            <div class="w-12 h-12 bg-blue-500/10 text-blue-500 rounded-xl flex items-center justify-center text-xl">
                <i class="fa-solid fa-users"></i>
            </div>
            <div>
                <div class="text-sm text-gray-500 dark:text-gray-400">المحاولات</div>
                <div class="text-xl font-bold text-gray-900 dark:text-white">{{ $quiz->attempts()->count() }}</div>
            </div>
        </div>
        <div class="bg-white dark:bg-[#080C14] rounded-2xl p-5 border border-gray-100 dark:border-gray-800 flex items-center gap-4">
            <div class="w-12 h-12 {{ $quiz->quiz_status === 'published' ? 'bg-green-500/10 text-green-500' : 'bg-yellow-500/10 text-yellow-500' }} rounded-xl flex items-center justify-center text-xl">
                <i class="fa-solid {{ $quiz->quiz_status === 'published' ? 'fa-eye' : 'fa-eye-slash' }}"></i>
            </div>
            <div>
                <div class="text-sm text-gray-500 dark:text-gray-400">الحالة</div>
                <div class="text-lg font-bold text-gray-900 dark:text-white">{{ $quiz->quiz_status === 'published' ? 'منشور' : 'مسودة' }}</div>
            </div>
        </div>
    </div>

    <!-- Tabs Navigation -->
    <div class="bg-white dark:bg-[#080C14] rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 p-1 flex overflow-x-auto hide-scrollbar">
        <button wire:click="setTab('questions')" class="flex-1 py-3 px-4 rounded-xl text-sm font-medium transition-all duration-200 flex items-center justify-center gap-2" :class="activeTab === 'questions' ? 'bg-primary text-white shadow-md' : 'text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 hover:bg-gray-50 dark:hover:bg-white/5'">
            <i class="fa-solid fa-list-check"></i>
            الأسئلة
        </button>
        <button wire:click="setTab('attempts')" class="flex-1 py-3 px-4 rounded-xl text-sm font-medium transition-all duration-200 flex items-center justify-center gap-2" :class="activeTab === 'attempts' ? 'bg-primary text-white shadow-md' : 'text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 hover:bg-gray-50 dark:hover:bg-white/5'">
            <i class="fa-solid fa-users-viewfinder"></i>
            المحاولات
        </button>
        <button wire:click="setTab('statistics')" class="flex-1 py-3 px-4 rounded-xl text-sm font-medium transition-all duration-200 flex items-center justify-center gap-2" :class="activeTab === 'statistics' ? 'bg-primary text-white shadow-md' : 'text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 hover:bg-gray-50 dark:hover:bg-white/5'">
            <i class="fa-solid fa-chart-pie"></i>
            الإحصائيات
        </button>
    </div>

    <!-- Tab Content -->
    <div class="mt-6">
        @if ($activeTab === 'questions')
            <livewire:teacher.quiz.manage-questions :quiz="$quiz" :key="'q-'.$quiz->id" />
        @elseif ($activeTab === 'attempts')
            <livewire:teacher.quiz.manage-attempts :quiz="$quiz" :key="'a-'.$quiz->id" />
        @elseif ($activeTab === 'statistics')
            <livewire:teacher.quiz.manage-statistics :quiz="$quiz" :key="'s-'.$quiz->id" />
        @endif
    </div>
</div>

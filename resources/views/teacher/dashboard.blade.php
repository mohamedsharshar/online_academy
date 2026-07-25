<x-app-layout>
    <div class="min-h-screen flex items-center justify-center bg-slate-50 dark:bg-slate-900">
        <div class="text-center space-y-6">
            <h1 class="text-4xl font-bold text-primary dark:text-sky-400">مرحباً بك في لوحة تحكم المعلم!</h1>
            <p class="text-lg text-slate-600 dark:text-slate-400">تم تسجيل الدخول بنجاح كمعلم.</p>

            <a href="{{ route('chat.index') }}" class="inline-block px-6 py-2 bg-indigo-500 hover:bg-indigo-600 text-white rounded-lg shadow-md transition-colors font-bold mt-4">
                <i class="fa-solid fa-comments ml-2"></i> الدخول إلى رسائل الطلاب
            </a>
            
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="px-6 py-2 bg-rose-500 hover:bg-rose-600 text-white rounded-lg shadow-md transition-colors font-bold">
                    تسجيل الخروج
                </button>
            </form>
        </div>
    </div>
</x-app-layout>

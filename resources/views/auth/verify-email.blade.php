@extends('layouts.auth')

@section('content')
<div class="w-full min-h-[calc(100vh-64px)] flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-white dark:bg-[#0D1117] rounded-3xl shadow-xl border border-slate-100 dark:border-slate-800 p-8 text-center">
        
        <div class="w-20 h-20 bg-emerald-50 dark:bg-emerald-900/20 rounded-full flex items-center justify-center mx-auto mb-6 text-emerald-500">
            <i data-lucide="mail" class="w-10 h-10"></i>
        </div>

        <h1 class="text-2xl font-bold text-slate-800 dark:text-white mb-4">تحقق من بريدك الإلكتروني</h1>
        
        <p class="text-slate-600 dark:text-slate-400 mb-8 leading-relaxed">
            لقد أرسلنا رابط التحقق إلى بريدك الإلكتروني. يرجى النقر على الرابط لتفعيل حسابك والمتابعة.
        </p>

        @if (session('message'))
            <div class="mb-6 p-4 bg-emerald-50 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-400 rounded-xl text-sm border border-emerald-100 dark:border-emerald-800/30">
                {{ session('message') }}
            </div>
        @endif

        <div class="space-y-4">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="w-full py-3 px-6 bg-sahaba-dark hover:bg-sky-600 text-white rounded-xl font-bold transition-all flex items-center justify-center gap-2">
                    <i data-lucide="send" class="w-4 h-4"></i>
                    إعادة إرسال الرابط
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full py-3 px-6 bg-transparent border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-300 rounded-xl font-bold transition-all">
                    تسجيل الخروج
                </button>
            </form>
        </div>

    </div>
</div>
@endsection

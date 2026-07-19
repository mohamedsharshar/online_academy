<!-- CTA Section -->
<section class="py-24 relative overflow-hidden">
    <div class="absolute inset-0 bg-sky-600"></div>
    <!-- Abstract shapes -->
    <div class="absolute top-0 right-0 w-96 h-96 bg-cyan-500 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob"></div>
    <div class="absolute top-0 left-0 w-96 h-96 bg-cyan-500 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob animation-delay-2000"></div>
    <div class="absolute -bottom-32 left-1/2 w-96 h-96 bg-pink-500 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob animation-delay-4000"></div>
    
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center" data-aos="zoom-in">
        <h2 class="text-4xl md:text-5xl font-extrabold text-white mb-6">مستعد لتغيير مستقبلك؟</h2>
        <p class="text-xl text-sky-100 mb-10 max-w-2xl mx-auto">انضم لأكثر من ١٠٠ ألف طالب يتعلمون ويطورون مسيرتهم المهنية على مسارات.</p>
        
        <div class="flex flex-col sm:flex-row justify-center gap-4">
            <a href="{{ route('register') }}" class="px-8 py-4 bg-white dark:bg-[#080C14] text-sky-600 font-bold rounded-xl hover:bg-slate-50 dark:bg-[#0A101A] transition-colors shadow-xl hover:scale-105 active:scale-95 duration-200">
                ابدأ الآن مجاناً
            </a>
            <a href="{{ route('pricing') }}" class="px-8 py-4 bg-sky-500/30 text-white border border-sky-400/50 font-bold rounded-xl hover:bg-sky-500/50 transition-colors backdrop-blur-sm">
                شاهد خطط الأسعار
            </a>
        </div>
        <p class="text-sm text-sky-200 mt-6">لا حاجة لبطاقة ائتمانية للبدء المجاني.</p>
    </div>
</section>

<style>
    @keyframes blob {
        0% { transform: translate(0px, 0px) scale(1); }
        33% { transform: translate(30px, -50px) scale(1.1); }
        66% { transform: translate(-20px, 20px) scale(0.9); }
        100% { transform: translate(0px, 0px) scale(1); }
    }
    .animate-blob {
        animation: blob 7s infinite;
    }
    .animation-delay-2000 {
        animation-delay: 2s;
    }
    .animation-delay-4000 {
        animation-delay: 4s;
    }
</style>
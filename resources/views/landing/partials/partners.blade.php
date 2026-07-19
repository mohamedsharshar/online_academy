<!-- Partners section -->
<section class="py-12 overflow-hidden bg-slate-50 dark:bg-[#0A101A]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-8 text-center">
        <p class="text-sm font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-widest">Trusted by leading universities & companies</p>
    </div>
    
    <!-- Infinite Marquee -->
    <div class="flex overflow-hidden group">
        <div class="flex space-x-12 rtl:space-x-reverse animate-marquee items-center opacity-50 grayscale group-hover:grayscale-0 transition-all duration-500">
            <!-- Logos -->
            <h3 class="text-2xl font-bold text-sahaba-dark dark:text-white whitespace-nowrap px-8">Google</h3>
            <h3 class="text-2xl font-bold text-sahaba-dark dark:text-white whitespace-nowrap px-8">Microsoft</h3>
            <h3 class="text-2xl font-bold text-sahaba-dark dark:text-white whitespace-nowrap px-8">Amazon</h3>
            <h3 class="text-2xl font-bold text-sahaba-dark dark:text-white whitespace-nowrap px-8">Harvard</h3>
            <h3 class="text-2xl font-bold text-sahaba-dark dark:text-white whitespace-nowrap px-8">MIT</h3>
            <h3 class="text-2xl font-bold text-sahaba-dark dark:text-white whitespace-nowrap px-8">Stanford</h3>
            <!-- Duplicated for infinite scroll -->
            <h3 class="text-2xl font-bold text-sahaba-dark dark:text-white whitespace-nowrap px-8">Google</h3>
            <h3 class="text-2xl font-bold text-sahaba-dark dark:text-white whitespace-nowrap px-8">Microsoft</h3>
            <h3 class="text-2xl font-bold text-sahaba-dark dark:text-white whitespace-nowrap px-8">Amazon</h3>
            <h3 class="text-2xl font-bold text-sahaba-dark dark:text-white whitespace-nowrap px-8">Harvard</h3>
            <h3 class="text-2xl font-bold text-sahaba-dark dark:text-white whitespace-nowrap px-8">MIT</h3>
            <h3 class="text-2xl font-bold text-sahaba-dark dark:text-white whitespace-nowrap px-8">Stanford</h3>
        </div>
    </div>
</section>

<style>
    .animate-marquee {
        animation: marquee 25s linear infinite;
    }
    @keyframes marquee {
        0% { transform: translateX(0%); }
        100% { transform: translateX(-50%); }
    }
    html[dir="rtl"] .animate-marquee {
        animation: marquee-rtl 25s linear infinite;
    }
    @keyframes marquee-rtl {
        0% { transform: translateX(0%); }
        100% { transform: translateX(50%); }
    }
</style>
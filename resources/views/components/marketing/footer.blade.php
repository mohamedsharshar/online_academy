    <!-- Footer -->
    <footer class="pt-16 pb-8 border-t-4 border-primary bg-lightBg dark:bg-darkBg transition-colors duration-300 relative z-20">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
            
            <!-- Brand Info -->
            <div class="md:col-span-2 lg:col-span-2">
                <div class="flex items-center gap-2 mb-6">
                    <!-- Path/Nodes Logo for Masarat -->
                    <svg class="w-8 h-8 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 19l8-8 3 3 5-5"></path>
                        <circle cx="4" cy="19" r="2" fill="currentColor"></circle>
                        <circle cx="20" cy="9" r="2" fill="currentColor"></circle>
                        <circle cx="12" cy="11" r="2" fill="currentColor"></circle>
                    </svg>
                    <span class="text-3xl font-black">مسارات</span>
                </div>
                <p class="text-slate-500 dark:text-slate-400 text-sm max-w-sm mb-6 leading-relaxed font-medium">
                    منصتك الأولى للتعلم عن بُعد. نوفر لك مساراً تعليمياً سحابياً متكاملاً يضمن لك التفوق والوصول لأهدافك الأكاديمية بسهولة مع أفضل المعلمين.
                </p>
                <div class="flex gap-4">
                    <!-- Social Icons -->
                    <a href="#" class="w-10 h-10 rounded-full bg-slate-200 dark:bg-darkSurface flex items-center justify-center text-slate-500 hover:bg-primary hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-slate-200 dark:bg-darkSurface flex items-center justify-center text-slate-500 hover:bg-primary hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div>
                <h4 class="font-bold mb-6 text-lg">روابط سريعة</h4>
                <ul class="space-y-3 text-sm text-slate-500 dark:text-slate-400 font-medium">
                    <li><a href="{{ route('about') }}" class="hover:text-primary transition-colors">عن المنصة</a></li>
                    <li><a href="{{ route('courses') }}" class="hover:text-primary transition-colors">تصفح الكورسات</a></li>
                    <li><a href="{{ route('teachers') }}" class="hover:text-primary transition-colors">المدرسين المتميزين</a></li>
                    <li><a href="{{ route('faq') }}" class="hover:text-primary transition-colors">الأسئلة الشائعة (FAQ)</a></li>
                    <li><a href="{{ route('blog') }}" class="hover:text-primary transition-colors">المدونة التعليمية</a></li>
                </ul>
            </div>

            <!-- Contact Support -->
            <div>
                <h4 class="font-bold mb-6 text-lg">تواصل معنا</h4>
                <ul class="space-y-4 text-sm text-slate-500 dark:text-slate-400 font-medium">
                    <li class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center text-primary shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        </div>
                        <div class="flex flex-col gap-1">
                            <span dir="ltr">+20 100 383 1471</span>
                            <span dir="ltr">+20 114 379 3976</span>
                        </div>
                    </li>
                    <li class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center text-primary shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <div class="flex flex-col gap-1">
                            <span dir="ltr">mmshsh05@gmail.com</span>
                            <span dir="ltr">mustafa.ayman776@gmail.com</span>
                        </div>
                    </li>
                    <li class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center text-primary shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <div class="flex flex-col gap-1">
                            <span>المنوفية ، جمهورية مصر العربية</span>
                            <span>الغربية ، جمهورية مصر العربية</span>
                        </div>
                    </li>
                </ul>
            </div>
        </div>

        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 mt-12 pt-8 border-t border-slate-200 dark:border-slate-800 flex flex-col md:flex-row justify-center md:justify-between items-center gap-4 text-sm text-slate-400 font-medium text-center">
            <p>© {{ date('Y') }} منصة مسارات. جميع الحقوق محفوظة.</p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="{{ route('terms') }}" class="hover:text-primary transition-colors">شروط الاستخدام</a>
                <a href="{{ route('privacy') }}" class="hover:text-primary transition-colors">سياسة الخصوصية</a>
            </div>
        </div>
    </footer>